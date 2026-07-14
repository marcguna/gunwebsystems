<?php

namespace App\Mail;

use App\sysmaster;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;

use App\enquiry_basket;
use App\enquiry_basket_details;


class sendEnquiryMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mailData;
    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($mailData)
    {
        $this->data = $mailData;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {

        $enquiryDetail = enquiry_basket_details::where('qn_number','=',$this->data['EnNumber'])->first();

        $enquiryProDetail = enquiry_basket::where('qn_number','=',$this->data['EnNumber'])->get();
        // dd($enquiryProDetail[0]["eb_pro_code"]);
        $proRefCode = DB::table('product')->select('pro_ref_code')->where('prod_product_code','=', $enquiryProDetail[0]["eb_pro_code"])->first();

        $quickQuoteemail = sysmaster::where('sysm_val_type','Enquiry_Basket_Email')->where('sysm_def_id','from')->first();
        $referencecode = sysmaster::where('sysm_def_id','reference_code_show')->first();
        $productcode = sysmaster::where('sysm_def_id','product_code_show')->first();

        return $this->from($quickQuoteemail->sysm_value,'Micromarketing Australia')
            ->subject('Enquiry Basket Quote Requested')->view('email_enquiry_basket')
            ->with(['data'=>$enquiryProDetail, 'data2'=>$enquiryDetail, 'reference_code'=>$proRefCode->pro_ref_code, 'ref_code_show'=>$referencecode->sysm_value,'pro_code_show'=>$productcode->sysm_value]);
    }
}
