<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\enquiry_basket;
use App\enquiry_basket_details;

class EnquiryBaskerController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["enquiryBasket"] = enquiry_basket_details::all();
        return view('backend.enquiry_quote.index')->with($arr);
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
       $arr["enquiryDeatils"] = enquiry_basket_details::where('qn_number',$id)->first();
       
       $arr["enquiryBasket"] = DB::table('enquiry_basket')
                               ->join('product','prod_product_code','=','eb_pro_code', 'left outer')
                               ->join('supplier','supp_code','=','prod_supplier_code' , 'left outer')
                               ->select('enquiry_basket.*','prod_supplier_code','supp_name')->where('qn_number',$id)->orderBy('id','ASC')->get();

       //$arr["enquiryBasket"] = enquiry_basket::where('qn_number',$id)->orderBy('id','ASC')->get();
       return view('backend.enquiry_quote.view')->with($arr);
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

        return redirect('EnquiryBasketCount')->with('message','Status Successfully Updated');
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
}
