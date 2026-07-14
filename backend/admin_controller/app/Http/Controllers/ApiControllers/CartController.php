<?php

namespace App\Http\Controllers\ApiControllers;

use App\cart;
use App\Http\Controllers\Controller;

use App\Mail\sendOrderMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

use App\enquiry_basket;
use App\enquiry_basket_details;
use App\Mail\quickQuoteMail;
use App\quick_quote_request;
use App\sysmaster;
use App\quote_number;
use App\client;

class CartController extends Controller
{
    /**
     * POST /api/cart
     * Expected JSON body:
     * {
     *   "proCode": "PRODUCT_CODE",
     *   "cart_session_id": "cs_xxx" | null,
     *   "quantity": ["250-123.45","500-189.00"] | [ {"qty":250,"price":123.45}, ... ],
     *   "decoName": [ "[{\"name\":\"Screen Print\",\"unit\":0.2,\"setup\":30}]", "" ],
     *   "buyNow": true | false
     * }
     */
    public function cart(Request $request): JsonResponse
    {
        // Validate payload
        $validated = $request->validate([
            'proCode'          => 'required|string|max:255',
            'quantity'         => 'required|array|min:1',     // ["250-123.45"] or [{qty,price}]
            'quantity.*'       => 'required',
            'decoName'         => 'nullable|array',           // aligned with quantity indexes
            'cart_session_id'  => 'nullable|string|max:191',  // client-generated id
            'buyNow'           => 'nullable',                 // bool-like
            'additionalInfo'   => 'nullable|string|max:2000', // NEW
        ]);

        // Use client-provided session id or generate UUID (stateless)
        $sessionId = $request->header('X-Cart-Session-Id')
                    ?: $request->cookie('cart_session_id')
                    ?: $request->query('cart_session_id')
                    ?: $request->input('cart_session_id');
                        
        
        if (!is_string($sessionId) || $sessionId === '') {
            $sessionId = (string) Str::uuid();
        }

        // NEW: capture once (same note goes on all rows)
        $additional = trim((string) $request->input('additionalInfo', ''));

        $rows = [];

        foreach ((array) $request->input('quantity', []) as $i => $item) {
            $qty   = 0;
            $price = 0.0;

            // Accept "qty-price" string or object { qty, price }
            if (is_array($item)) {
                $qty   = (int) ($item['qty']   ?? 0);
                $price = round((float) ($item['price'] ?? 0), 2);
            } else {
                [$q, $p] = array_pad(explode('-', (string) $item, 2), 2, 0);
                $qty   = (int) $q;
                $price = round((float) $p, 2);
            }

            if ($qty <= 0) {
                continue; // skip invalid rows
            }

            // Decoration for this row (stringified JSON or empty string)
            $decoration = $request->input("decoName.$i"); // may be JSON string or array or null
            if (is_array($decoration)) {
                $decoration = json_encode($decoration, JSON_UNESCAPED_SLASHES);
            } elseif (is_string($decoration)) {
                $decoration = trim($decoration);
                if ($decoration === '' || strtolower($decoration) === 'null') {
                    $decoration = null;
                }
            } else {
                $decoration = null;
            }

            $rows[] = [
                'cart_session_id'    => $sessionId,
                'cart_product_code'  => $request->proCode,
                'client_id'          => $request->client_id,
                'cart_decoration'    => $decoration ?? '', // use '' if your column is NOT NULL
                'cart_product_qty'   => $qty,
                'cart_product_price' => $price,            // already includes margin + deco logic client-side
                'cart_buy_now'       => $request->boolean('buyNow', true) ? 1 : 0,
                'cart_additional'    => $additional, // NEW
                'created_at'         => now(),
                'updated_at'         => now(),
            ];
        }

        if (!$rows) {
            return response()->json([
                'success' => false,
                'message' => 'No valid quantity rows found.',
            ], 422);
        }

        try {
            DB::table('cart')->insert($rows);
        } catch (\Throwable $e) {
            // Log and return a safe JSON error
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Insert failed',
            ], 500);
        } finally {
            DB::disconnect();
        }

        return response()->json([
            'success'    => true,
            'inserted'   => count($rows),
            'session_id' => $sessionId,
        ], 201);
    }

    public function QuickQuote(Request $request): JsonResponse
    {
        try {
            // Log incoming request data for debugging
            \Log::info('Quick Quote Request Data:', $request->all());

            // Validate request - Make sure all fields are included
            $validated = $request->validate([
                'QuickQuote_FullName' => 'required|string|max:255',
                'QuickQuote_Email' => 'required|email|max:255',
                'proCode' => 'required|string',
                'proSeo' => 'required|string',
                'proName' => 'required|string',
                'QuickQuote_Quantity' => 'required|integer|min:1',
                'QuickQuote_PrintColours' => 'required|string|max:255', // Removed nullable since it's required
                'QuickQuote_Company' => 'nullable|string|max:255',
                'QuickQuote_State' => 'nullable|string|max:255',
                'QuickQuote_TelNumber' => 'nullable|string|max:20',
                'QuickQuote_Comments' => 'nullable|string',
            ]);

            \Log::info('Validated Data:', $validated);

            // Verify reCAPTCHA
            $recaptchaSecret = '6LfZ4g0tAAAAAN10tJk-jdOjZnKXxbhTq6hf0YNB';
            $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $recaptchaSecret,
                'response' => $request->input('g-recaptcha-response')
            ]);

            if (!$recaptchaResponse->json('success')) {
                return response()->json(['message' => 'reCAPTCHA verification failed'], 422);
            }

            // Save data - Make sure field names match exactly
            $data = [
                'qqr_client' => $validated['QuickQuote_FullName'],
                'qqr_client_email' => $validated['QuickQuote_Email'],
                'qqr_pro_code' => $validated['proCode'],
                'qqr_pro_seo' => $validated['proSeo'],
                'qqr_pro_name' => $validated['proName'],
                'qqr_qty' => $validated['QuickQuote_Quantity'],
                'qqr_print_color' => $validated['QuickQuote_PrintColours'],
                'qqr_company' => $validated['QuickQuote_Company'] ?? null,
                'qqr_state' => $validated['QuickQuote_State'] ?? null,
                'qqr_contact' => $validated['QuickQuote_TelNumber'] ?? null,
                'qqr_comments' => $validated['QuickQuote_Comments'] ?? null,
                'created_at' => now(),
                'updated_at' => now()
            ];

            \Log::info('Data to insert:', $data);

            $result = quick_quote_request::insert($data);

            if (!$result) {
                \Log::error('Failed to insert quick quote data');
                return response()->json(['message' => 'Failed to save enquiry'], 500);
            }

            // Send email with better error handling
            try {

                // Get TO email
                $toEmail = sysmaster::where('sysm_val_type','Quick_Enquiry_Email')
                    ->where('sysm_def_id','to')
                    ->value('sysm_value');
                    
            
                if (!$toEmail) {
                    \Log::warning('No TO email configured for Quick Quote');
                } else {
            
                    // Get CC emails
                    $ccEmails = sysmaster::where('sysm_val_type','Quick_Enquiry_Email')
                        ->where('sysm_def_id','Cc')
                        ->value('sysm_value');
            
                    // Convert comma emails → array
                    $ccArray = [];
            
                    if (!empty($ccEmails)) {
                        $ccArray = array_filter(
                            array_map('trim', explode(',', $ccEmails))
                        );
                    }
            
                    // Add customer email to CC
                    if (!empty($request->QuickQuote_Email)) {
                        $ccArray[] = trim($request->QuickQuote_Email);
                    }
            
                    // Build mail
                    $mail = Mail::to($toEmail);
            
                    if (!empty($ccArray)) {
                        $mail->cc($ccArray);
                    }
            
                    // Send mail
                    $mail->send(new quickQuoteMail($data));
            
                    \Log::info('Quick Quote email sent successfully');
                }
            
            } catch (\Exception $emailError) {
            
                \Log::error('Quick Quote Email Error: ' . $emailError->getMessage());
            }

            return response()->json(['message' => 'Enquiry submitted successfully']);

        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation Error:', $e->errors());
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            \Log::error('Quick Quote Error: ' . $e->getMessage() . ' in ' . $e->getFile() . ' line ' . $e->getLine());
            return response()->json([
                'message' => 'Server error occurred',
                'error' => $e->getMessage()
            ], 500);
        }
    }


}
