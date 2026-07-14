<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

use App\supplier;
use App\product;


class SupplierController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $supplier2 = DB::table('product')->rightJoin('supplier','supp_code','=','prod_supplier_code')->select(DB::raw('count(prod_supplier_code) as count'),'supplier.*');

        $supplier1 = DB::table('supplier')
                     ->leftJoin('product','prod_supplier_code','=','supp_code')
                     ->select(DB::raw('count(prod_supplier_code) as count'),'supplier.*')->groupBy('supp_code')->unionAll($supplier2)->get();
                     
        $arr["supplier"] = $supplier1;

        return view('backend.supplier.view')->with($arr);
    }
    
    public function supplierBuyNow(Request $request)
    {
        // echo $request->mode;
        // echo $request->prodCode;
        
        if($request->input('mode')=="true")
        {
            $mode = "1";
        }else{
            $mode = "0";
        }
        
        supplier::where('supp_code',$request->input('suppCode'))->update
                ([
                    'supp_buy_now' => $mode
                ]);
                
                echo $mode;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.supplier.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,supplier $supplier)
    {
        
        $result= supplier::where('supp_code', $request->supp_code)->first();

        if ($result)
            return Redirect::back()->with('message','Supplier Code already exist');

        //insert sql
        $supplier->supp_code = $request->supp_code;
        $supplier->supp_name = $request->supp_name;
        $supplier->supp_generic_catalogue = $request->supp_generic_catalogue;
        $supplier->supp_address1 = $request->supp_address1;
        $supplier->supp_address2 = $request->supp_address2;
        $supplier->supp_address3 = $request->supp_address3;
        $supplier->supp_email = $request->supp_email;
        $supplier->supp_telephone = $request->supp_telephone;
        $supplier->supp_fax = $request->supp_fax;
        $supplier->supp_product_image_path = $request->supp_product_image_path;
        $supplier->supp_margin = $request->supp_margin;
        $supplier->supp_seq_no = $request->supp_seq_no;
        if($request->supp_api_request=="1")
        $supplier->supp_api_request = $request->supp_api_request;
        else
        $supplier->supp_api_request = 0;
        $supplier->supp_flag = 1;

        //Before upload checking client selected the logo or not
        if ($request->file('supp_supplier_logo')) {
            $imageName = $this->upload($request);
            $supplier->supp_supplier_logo = $imageName;
        }
        $supplier->save();

        return redirect('SupplierCont')->with('message','Successfully Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
        
        if($request->sequnce!="")
        {
             DB::table('supplier')->where('id','=',$request->suppId)->update([
                        'supp_seq_no' => $request->sequnce,
                      ]);
                       
                    return redirect('SupplierCont')->with('message','Successfully Sequence Number Updated');
        }else
        {
              $status = explode("-",$id);
       
              if($status[1]=="1")
              {
                  DB::table('supplier')->where('id','=',$status[0])->update([
                        'supp_flag' => '0',
                      ]);
                       
                    return redirect('SupplierCont')->with('message','Successfully Disabled');
                       
              }elseif($status[1]=="0"){
                   
                  DB::table('supplier')->where('id','=',$status[0])->update([
                        'supp_flag' => '1',
                      ]);
                       
                      return redirect('SupplierCont')->with('message','Successfully Active');
              }else{
                   
                  return redirect('SupplierCont')->with('message','Something Went Wrong');
                   
              }
        }
        
       
       
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(supplier $SupplierCont)
    {
        $arr["supplier"] = $SupplierCont;
        return view('backend.supplier.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,supplier $SupplierCont)
    {
        //insert sql
        $SupplierCont->supp_code = $request->supp_code;
        $SupplierCont->supp_name = $request->supp_name;
        $SupplierCont->supp_generic_catalogue = $request->supp_generic_catalogue;
        $SupplierCont->supp_address1 = $request->supp_address1;
        $SupplierCont->supp_address2 = $request->supp_address2;
        $SupplierCont->supp_address3 = $request->supp_address3;
        $SupplierCont->supp_email = $request->supp_email;
        $SupplierCont->supp_telephone = $request->supp_telephone;
        $SupplierCont->supp_fax = $request->supp_fax;
        $SupplierCont->supp_product_image_path = $request->supp_product_image_path;
        $SupplierCont->supp_margin = $request->supp_margin;
        $SupplierCont->supp_seq_no = $request->supp_seq_no;
        if($request->supp_api_request=="1")
        $SupplierCont->supp_api_request = $request->supp_api_request;
        else
        $SupplierCont->supp_api_request = 0;
        $SupplierCont->supp_flag = 1;

        //Before upload checking client selected the logo or not
        if ($request->file('supp_supplier_logo')) {
            $imageName = $this->upload($request);
            $SupplierCont->supp_supplier_logo = $imageName;
        }
        $SupplierCont->save();

        return redirect('SupplierCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
       $supplier = supplier::where('id',$id)->first();

        $product = DB::table('product')->select(DB::raw('count(prod_product_code) as count'))->where('prod_supplier_code',$supplier->supp_code)->first();
        

          if($product->count!="0")
          {
              return redirect('SupplierCont')->with('message','This supplier has products in products table, Please clear products before delete supplier.');
          }else
              {
                  supplier::destroy($id);
                  return redirect('SupplierCont')->with('message','Successfully Deleted');
              }


    }

    function upload(request $request)
    {

        $image = $request->file('supp_supplier_logo');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("supplier_logo"), $new_name);
        return $new_name;

    }
}
