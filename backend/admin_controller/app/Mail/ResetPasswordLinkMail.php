<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

use App\sysmaster;

class ResetPasswordLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Get the message envelope.
     */
    public function build()
    {
        $quickQuoteemail = sysmaster::where('sysm_val_type','Reset_Password')->where('sysm_def_id','from')->first();
               
               return $this->from($quickQuoteemail->sysm_value,'Micromarketing Australia')
                       ->subject('Password Reset Link')->view('client_auth.forgetPasswordEmail')->with('data',$this->data);
    }
}
