<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

use App\supplier;
use App\product;
use App\product_line;
use App\quantity_break;
use App\category_product;


class SupplierDeleteController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // $arr["supplier"] = DB::table('supplier')
        //                       ->join('product','supp_code','=','prod_supplier_code')
        //                       ->select('prod_supplier_code','supp_code','supp_name')
        //                       ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();
        
        // return view('backend.supplier.stock')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["supplier"] = supplier::all();
        return view('backend.supplier_delete.view')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $returnMessage = "";
                              
        foreach($request->supp_range as $SupplierNameList)
        {
        
            $product_code = product::where('prod_supplier_code',$SupplierNameList)->get();

            foreach ($product_code as $proCode)
            {
                
                DB::table('feature_product_list')->insert([
                                    'fpl_sup_code' => $proCode->prod_supplier_code,
                                    'fpl_pro_code' => $proCode->prod_product_code,
                                    'fpl_flag' => $proCode->prod_new_arrival
                                ]);
                
                DB::table('product')->where('prod_product_code','=',$proCode->prod_product_code)->delete();
                DB::table('product_line')->where('prol_product_code','=',$proCode->prod_product_code)->delete();
                DB::table('quantity_break')->where('quab_product_code','=',$proCode->prod_product_code)->delete();
                DB::table('category_and_products')->where('catpro_prod_code','=',$proCode->prod_product_code)->delete();
            }
            
            // DB::table('supplier')->where('supp_code','=',$SupplierNameList)->delete();
            
            $returnMessage .= "<div> Supplier : ".$SupplierNameList."</div>"  ;
            
        }

       return redirect('SupplierDeleteCount/create')->with('message',$returnMessage.'Products Are Successfully Deleted');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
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
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }
}
