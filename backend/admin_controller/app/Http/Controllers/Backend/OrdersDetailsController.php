<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade as PDF;

use App\enquiry_basket;
use App\enquiry_basket_details;

class OrdersDetailsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["orderBasket"] = enquiry_basket_details::where('ebd_payment_type','=','Paid by PayPal')->orderBy('qn_number','DESC')->get();
        return view('backend.orders.index')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
       $arr["orderDeatils"] = enquiry_basket_details::where('qn_number',$id)->first();
       
       $arr["orderBasket"] = DB::table('enquiry_basket')
                               ->join('product','prod_product_code','=','eb_pro_code', 'left outer')
                               ->join('supplier','supp_code','=','prod_supplier_code' , 'left outer')
                               ->select('enquiry_basket.*','prod_supplier_code','supp_name')->where('qn_number',$id)->orderBy('qn_number','DESC')->get();

       //$arr["enquiryBasket"] = enquiry_basket::where('qn_number',$id)->orderBy('id','ASC')->get();
       return view('backend.orders.view')->with($arr);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        //echo $request->status;

        enquiry_basket_details::where('id',$id)->update([
           'ebd_status' => $request->status,
        ]);

        return redirect('OrderDetailsCount')->with('message','Status Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
    
    public function invoice(Request $request, $id)
    {
        $arr["orderDeatils"] = enquiry_basket_details::where('qn_number',$id)->first();
       
        $arr["orderBasket"] = DB::table('enquiry_basket')
                               ->join('product','prod_product_code','=','eb_pro_code', 'left outer')
                               ->join('supplier','supp_code','=','prod_supplier_code' , 'left outer')
                               ->select('enquiry_basket.*','prod_supplier_code','supp_name')->where('qn_number',$id)->orderBy('id','ASC')->get();
                               
        
        $pdf = \PDF::loadView('backend.orders.invoice', $arr);
        $fileName = $id;
        
        $pdf->save(public_path('invoices/'.$fileName.'.pdf'));
        //(public_path("Blog/blog_large_image"), $new_name);
        return $pdf->download($fileName.'.pdf');
    }
}
