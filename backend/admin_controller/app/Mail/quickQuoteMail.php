<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;

use App\sysmaster;

class quickQuoteMail extends Mailable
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
        $quickQuoteemail = sysmaster::where('sysm_val_type','Quick_Enquiry_Email')->where('sysm_def_id','from')->first();
        $referencecode = sysmaster::where('sysm_def_id','reference_code_show')->first();
        $productcode = sysmaster::where('sysm_def_id','product_code_show')->first();
        
        $proRefCode = DB::table('product')->select('pro_ref_code')->where('prod_product_code','=', $this->data["qqr_pro_code"])->first();

        return $this->from($quickQuoteemail->sysm_value,'Micromarketing Australia')
                    ->subject('Quote request from Micromarketing Australia')->view('email_quick_quote')
                    ->with(['data',$this->data, 'reference_code'=>$proRefCode->pro_ref_code, 'ref_code_show'=>$referencecode->sysm_value,'pro_code_show'=>$productcode->sysm_value]);
    }
}
