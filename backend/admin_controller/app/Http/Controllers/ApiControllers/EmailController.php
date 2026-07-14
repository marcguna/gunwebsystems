<?php

namespace App\Http\Controllers\ApiControllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

use App\sysmaster;
use App\Mail\contactEmail;
use App\Mail\quickQuoteMail;
use App\Mail\SubscribeMail;


class EmailController extends Controller
{
    public function contactEmail(Request $request): JsonResponse
    {
        // ✅ Validate API inputs
        $request->validate([
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email|max:150',
            'number'    => 'nullable|string|max:30',
            'subject'   => 'required|string|max:150',
            'enquiry'   => 'required|string|max:2000',
            'g-recaptcha-response' => 'required|string',
        ]);
    
        // ✅ reCAPTCHA token
        $token = $request->input('g-recaptcha-response');
    
        // ✅ Verify reCAPTCHA
        $recaptchaSecret = '6LfZ4g0tAAAAAN10tJk-jdOjZnKXxbhTq6hf0YNB';
        $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => $recaptchaSecret,
            'response' => $token,
            'remoteip' => $request->ip(),
        ]);
    
        if (!$recaptchaResponse->json('success')) {
            return response()->json(['message' => 'reCAPTCHA verification failed'], 422);
        }
    
        // ✅ Build email data (match your blade fields)
        $data = [
            'ContactPerson'  => $request->full_name,
            'ContactEmail'   => $request->email,
            'ContactNumber'  => $request->number,
            'ContactSubject' => $request->subject,
            'ContactMessage' => $request->enquiry,
        ];
    
        // ✅ Fetch email settings
        $quickQuoteemail = sysmaster::where('sysm_val_type', 'Contact_Email')
            ->where('sysm_def_id', 'to')
            ->first();
    
        $quickQuote = sysmaster::where('sysm_val_type', 'Contact_Email')
            ->where('sysm_def_id', 'Cc')
            ->first();
    
        $quickQuoteBcc = sysmaster::where('sysm_val_type', 'Contact_Email')
            ->where('sysm_def_id', 'Bcc')
            ->first();
    
        $bccArray = [];
    
        if (
            isset($quickQuoteBcc) &&
            isset($quickQuoteBcc->sysm_value) &&
            !empty($quickQuoteBcc->sysm_value)
        ) {
            $bccArray = array_filter(
                array_map('trim', explode(',', $quickQuoteBcc->sysm_value))
            );
        }

    
        /*
        |--------------------------------------------------------------------------
        | 1. Send confirmation email to customer
        |--------------------------------------------------------------------------
        */
        $customerData = $data;
        $customerData['view_name'] = 'contactus_user_email';
    
        Mail::to($request->email)
            ->send(new contactEmail($customerData));
    
        /*
        |--------------------------------------------------------------------------
        | 2. Send enquiry email to company
        |--------------------------------------------------------------------------
        */
        $adminData = $data;
        $adminData['view_name'] = 'email_contact_quote';
    
        $mail = Mail::to($quickQuoteemail->sysm_value);
    
        if ($quickQuote && !empty($quickQuote->sysm_value)) {
    
            $ccArray = array_filter(
                array_map('trim', explode(',', $quickQuote->sysm_value))
            );
    
            $mail->cc($ccArray);
        }
    
        if (!empty($bccArray)) {
            $mail->bcc($bccArray);
        }
    
        $mail->send(new contactEmail($adminData));
    
        // ✅ API response
        return response()->json([
            'message' => '✅ Thank you for contacting us — our team will be in touch soon.'
        ], 200);
    }
    
    public function subscribe(Request $request)
    {
        // ✅ Validate request
        $request->validate([
            'email' => 'required|email'
        ]);
    
        // ✅ Check if email already exists
        $existing = DB::table('subscribe_us')
            ->where('subscribe_email', $request->email)
            ->first();
    
        if ($existing) {
            return response()->json([
                'message' => '⚠️ This email is already subscribed.',
                'status'  => 'exists'
            ], 200); // ✅ always 200 (important)
        }
    
        // ✅ Insert new email
        DB::table('subscribe_us')->insert([
            'subscribe_email' => $request->email,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    
        try {
    
            // ✅ Fetch email settings
            $to = sysmaster::where('sysm_val_type', 'Contact_Email')
                ->where('sysm_def_id', 'to')
                ->first();
    
            $cc = sysmaster::where('sysm_val_type', 'Contact_Email')
                ->where('sysm_def_id', 'Cc')
                ->first();
    
            $bcc = sysmaster::where('sysm_val_type', 'Contact_Email')
                ->where('sysm_def_id', 'Bcc')
                ->first();
    
            // ✅ Prepare BCC array
            $bccArray = [];
            if ($bcc && !empty($bcc->sysm_value)) {
                $bccArray = array_filter(array_map('trim', explode(',', $bcc->sysm_value)));
            }
    
            // ✅ Mail data
            $data = [
                'email' => $request->email,
                'view_name' => 'subscribe_email_company',
                'ContactPerson' => 'Subscriber'
            ];
    
            // ❗ Safety check (avoid null crash)
            if ($to && !empty($to->sysm_value)) {
    
                $mail = Mail::to($to->sysm_value);
    
                // ✅ CC
                if ($cc && !empty($cc->sysm_value)) {
                    $ccArray = array_filter(array_map('trim', explode(',', $cc->sysm_value)));
                    $mail->cc($ccArray);
                }
    
                // ✅ BCC
                if (!empty($bccArray)) {
                    $mail->bcc($bccArray);
                }
    
                // ✅ Send mail
                $mail->send(new SubscribeMail($data));
            }
    
        } catch (\Exception $e) {
    
            Log::error('SUBSCRIBE MAIL ERROR: ' . $e->getMessage());
    
            return response()->json([
                'message' => 'Subscribed successfully, but email sending failed.',
                'status'  => 'mail_failed'
            ], 200);
        }
    
        // ✅ Final success response
        return response()->json([
            'message' => '✅ Successfully subscribed!',
            'status'  => 'success'
        ], 200);
    }
}