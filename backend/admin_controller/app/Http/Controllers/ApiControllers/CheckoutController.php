<?php

namespace App\Http\Controllers\ApiControllers;

use App\cart;
use App\Http\Controllers\Controller;


use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\enquiry_basket;
use App\enquiry_basket_details;
use App\Mail\quickQuoteMail;
use App\quick_quote_request;
use App\sysmaster;
use App\quote_number;
use App\client;

use App\Mail\sendEnquiryMail;
use App\Mail\sendOrderMail;

class CheckoutController extends Controller
{

    public function PlaceOrder(Request $request)
    {
        $quNumber = DB::table('quote_number')->select('qn_number')->first();

        $sessionId = $request->header('X-Cart-Session-Id')
            ?: $request->query('cart_session_id');

        // Optional safety check – never trust client input
        if (!$sessionId || !Str::startsWith($sessionId, 'cs_')) {
            $sessionId = null;
        }
        
        // Verify reCAPTCHA
        $recaptchaSecret = '6LfZ4g0tAAAAAN10tJk-jdOjZnKXxbhTq6hf0YNB';
        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $recaptchaSecret,
            'response' => $request->input('g-recaptcha-response')
        ]);

        if (!$recaptchaResponse->json('success')) {
            return response()->json(['message' => 'reCAPTCHA verification failed'], 422);
        }

        // ✅ Get cart details
        $cart = DB::table('cart')
            ->join('product','prod_product_code','=','cart_product_code')
            ->select(
                'product.prod_product_code',
                'product.product_name',
                'prod_supplier_code',
                'prod_seo_title',
                'product.prod_image1',
                'cart.id as cartId',
                'cart.*'
            )
            ->where('cart_session_id','=',$sessionId)
            ->get();

        // ✅ Cart validation: must not be empty
        if ($cart->isEmpty()) {
            return redirect()->back()->withErrors(['cart' => 'Your order cannot be placed because the cart is empty.'])->withInput();
        }

        // ✅ Calculate cart subtotal & total
        $cartSubtotal = 0;
        foreach ($cart as $c) {
            $qty   = (int) $c->cart_product_qty;
            $price = (float) ($c->cart_product_price ?? 0);
            $cartSubtotal += $price;
        }

        // ✅ Save cart items
        foreach ($cart as $key => $ebl) {
            DB::table('enquiry_basket')->insert([
                'qn_number'    => $quNumber->qn_number,
                'eb_pro_code'  => $ebl->prod_product_code,
                'eb_pro_seo'   => $ebl->prod_seo_title,
                'eb_pro_name'  => $ebl->product_name,
                'eb_pro_qty'   => $ebl->cart_product_qty,
                'eb_pro_price' => $ebl->cart_product_price,
                'eb_decoration'=> $ebl->cart_decoration,
                'eb_print_colours' => $request->colors,
                'eb_additional'=> $ebl->cart_additional,
            ]);
        }

        // ✅ Upload logo (if any)
        if ($request->file('new_logo') != "") {
            $imageName = $this->BuyNowupload($request);
        } else {
            $imageName = "";
        }

        $formattedDate = date("Y-m-d", strtotime($request->dateRequired));

        // ✅ Insert enquiry basket details with validated + computed totals
        $insertDate2 = [
            'qn_number'   => $quNumber->qn_number,
            'ebd_name'    => $request->firstName,
            'ebd_surname' => $request->lastName,
            'ebd_company' => $request->company,
            'ebd_email'   => $request->email,
            'ebd_contact' => $request->phone,
            'ebd_address' => $request->address1,
            'ebd_state'   => $request->state,
            'ebd_postcode'=> $request->postcode,
            'ebd_country' => $request->country,
            // ✅ enforce total from cart, never trust client amounts
            'ebd_sub_tot' => $cartSubtotal,
            'ebd_total'   => $cartSubtotal,
            'ebd_new_logo'=> $imageName,
            'ebd_approx_qty' => $request->quantity,
            'ebd_print_color' => $request->colors,
            'eb_requiredby'  => $formattedDate, // updated field
            'eb_notes'    => $request->additionalInfo,
            'ebd_cart'    => date('Y-m-d'),
        ];

        enquiry_basket_details::insert($insertDate2);

        // ✅ Update running quote number
        $updateNumber = $quNumber->qn_number + 1;
        quote_number::where('qn_number', $quNumber->qn_number)->update([
            'qn_number' => $updateNumber,
        ]);
        
        $contactName = $request->firstName." ".$request->lastName;
        
        // $promoCustomer = [
        //     "customer" => [
        //         "reference" => "MICRO-" . $quNumber->qn_number,
        //         "name" => $request->company ?: $contactName,
        //         "email" => $request->email,
        //         "phone" => $request->phone,
        //         "contact_name" => $contactName,
        //         "address" => [
        //             "line1" => $request->address1,
        //             "suburb" => $request->city,
        //             "state" => $request->state,
        //             "postcode" => $request->postcode,
        //         ]
        //     ]
        // ];
        
        // try {

        //     $response = Http::withHeaders([
        //         'X-PROMO-API-KEY' => '293d48beb502d8836a34cd139388402d',
        //         'X-PROMO-API-SECRET' => '814c161c869845850d4acb4f58431b115594d40112b67f06',
        //         'Content-Type' => 'application/json',
        //     ])
        //     ->post(
        //         'https://promooffice.gwspromoweb.com.au/promooffice-api/index.php?r=quoteEnquiryApi/customer',
        //         $promoCustomer
        //     );
        
        //     Log::info('PromoOffice Response', [
        //         'status' => $response->status(),
        //         'body' => $response->json(),
        //     ]);
        
        // } catch (\Exception $e) {
        
        //     Log::error('PromoOffice Error', [
        //         'message' => $e->getMessage(),
        //     ]);
        
        // }

        
        $mailData = [
            'EnNumber' => $quNumber->qn_number,
            'ebd_name' => $contactName,
            'ebd_email'=> $request->email,
        ];

        $quickQuoteemail = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')
            ->where('sysm_def_id', 'to')
            ->value('sysm_value');
        
        $quickQuote = sysmaster::where('sysm_val_type', 'Enquiry_Basket_Email')
            ->where('sysm_def_id', 'Cc')
            ->value('sysm_value');
        
        $ccArray = [];
        
        // add system CC emails if exist
        if (!empty($quickQuote)) {
            $ccArray = array_filter(
                array_map('trim', explode(',', $quickQuote))
            );
        }
        
        // add customer email
        if (!empty($request->email)) {
            $ccArray[] = $request->email;
        }
        
        $mail = Mail::to($quickQuoteemail);
        
        if (!empty($ccArray)) {
            $mail->cc($ccArray);
        }
        
        $mail->send(new sendOrderMail($mailData));

        // ✅ clear cart
        cart::where('cart_session_id', '=', $sessionId)->delete();

        DB::disconnect();

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your enquiry. A member of our team will be in touch shortly.'
        ]);
    }

    function BuyNowupload(request $request)
    {
        $image = $request->file('new_logo');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("new_logo_enquiry"), $new_name);
        return $new_name;
    }

}
