<?php

namespace App\Mail;

use App\sysmaster;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;


use App\enquiry_basket;
use App\enquiry_basket_details;


class sendOrderMail extends Mailable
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

        $enquiryProDetail = DB::table('enquiry_basket')
                              ->join('product','prod_product_code','=','eb_pro_code')
                              ->select('product.*','enquiry_basket.*')
                              ->where('qn_number','=',$this->data['EnNumber'])->orderBy('enquiry_basket.id','ASC')->get();

        $arr["orderDeatils"] = enquiry_basket_details::where('qn_number',$this->data['EnNumber'])->first();

        $arr["orderBasket"] = DB::table('enquiry_basket')
                               ->join('product','prod_product_code','=','eb_pro_code', 'left outer')
                               ->join('supplier','supp_code','=','prod_supplier_code' , 'left outer')
                               ->select('enquiry_basket.*','prod_supplier_code','supp_name')->where('qn_number',$this->data['EnNumber'])
                               ->orderBy('id','ASC')->get();

        $pdf = \PDF::loadView('backend.orders.invoice', $arr);

        $quickQuoteemail = sysmaster::where('sysm_val_type','Enquiry_Basket_Email')->where('sysm_def_id','from')->first();

        return $this->from($quickQuoteemail->sysm_value,'Micromarketing Australia')
            ->subject('Enquiry Basket Quote Requested')->view('order_email')->with(['data'=>$enquiryProDetail,'data2'=>$enquiryDetail]);
    }
}
