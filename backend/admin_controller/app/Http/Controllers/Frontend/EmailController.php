<?php

namespace App\Http\Controllers\Frontend;

use App\Mail\contactEmail;
use App\Mail\quickQuoteMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\sysmaster;
use Illuminate\Support\Facades\Mail;

class EmailController extends Controller
{
    public function contactEmail(Request $request)
    {

        $data = array(
          'ContactPerson'=>  $request->FullName,
          'ContactEmail'=>   $request->Email,
          'ContactNumber'=>   $request->Number,
          'ContactMessage'=> $request->Enquiry,
        );

        $token = $request->input('g-recaptcha-response');

        if(strlen($token)>0)
        {

            $quickQuoteemail = sysmaster::where('sysm_val_type', 'Contact_Email')->where('sysm_def_id', 'to')->first();

            $quickQuote = sysmaster::where('sysm_val_type', 'Contact_Email')->where('sysm_def_id', 'Cc')->first();
            $quickQuoteBcc = sysmaster::where('sysm_val_type', 'Contact_Email')->where('sysm_def_id', 'Bcc')->first();
            
            // $recipients = [
            //     'ajerad30@gmail.com',
            //     'prabavicknesh@gmail.com'
            // ];
            
            $array = explode(",", $quickQuoteBcc->sysm_value);

            if ($quickQuote->sysm_value!=null && $quickQuoteBcc->sysm_value!=null) 
            {
                $data['view_name'] = 'email_contact_quote';
                Mail::to($request->Email)->send(new contactEmail($data));
             
                $data['view_name'] = 'contact_email_company';
                Mail::to($quickQuoteemail->sysm_value)->cc($quickQuote->sysm_value)->bcc($array)->send(new contactEmail($data));
            }elseif($quickQuote->sysm_value!=null && $quickQuoteBcc->sysm_value==null)
            {
                $data['view_name'] = 'contact_email_company';
                Mail::to($quickQuoteemail->sysm_value)->cc($quickQuote->sysm_value)->send(new contactEmail($data));
            }
            else {
                $data['view_name'] = 'email_contact_quote';
                Mail::to($quickQuoteemail->sysm_value)->cc($request->Email)->send(new contactEmail($data));
              
                $data['view_name'] = 'contact_email_company';
                Mail::to($quickQuoteemail->sysm_value)->send(new contactEmail($data));
            }

            return redirect()->back()->with('message','Thank you for contacting us.');
        }else{
            return redirect()->back()->with('message','Please make sure your not a robot');
        }




    }
}