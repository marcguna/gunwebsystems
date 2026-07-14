<?php

namespace App\Mail;

use App\sysmaster;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class cronStatusEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $quickQuoteemail = sysmaster::where('sysm_val_type','cron status email')->where('sysm_def_id','from')->first();

        // return $this->from($quickQuoteemail->sysm_value,$this->data['ContactPerson'])
        //       ->subject('Contact Us Enquiry')->view('email_contact_quote')->with('data',$this->data);
               
               return $this->from($quickQuoteemail->sysm_value,'name')
                       ->subject('subject')->view($this->data['cronfailier_mail'])->with('data',$this->data);
    }
}
