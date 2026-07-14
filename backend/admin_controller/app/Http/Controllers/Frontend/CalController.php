<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CalController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr['qtyResult']="";
        $arr['productResult']="";
        $arr['suppResult']="";
        $arr['pId']="";
        $arr['sysMasterResult']="";
        $arr['decorationlist'];
        $arr['supplierlist'];

        return view('calculater')->with($arr);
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
        // echo $request->proId;
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request, $id,$dId)
    {
        
        //echo $id;
        
        $arr['qtyResult'] = DB::table('quantity_break')->select('quantity_break.*')->where('quab_product_code', '=', $id)->get();
        $arr['productResult'] = DB::table('product')->select('product_name', 'prod_long_description', 'prod_supplier_code','prod_decoration_type')->where('prod_product_code', '=', $id)->get();
        // select all decorations 
        $arr['decorationlist'] = DB::table('decoration')->select('deco_print_type', 'deco_name')->where('deco_flag', '!=', 0)->where('deco_is_main_type', '=', 1)->orderBy('deco_print_type', 'DESC')->take(100)->get();
        $arr['supplierlist'] = DB::table('supplier')->select('supp_code', 'supp_name', 'supp_margin')->where('supp_flag', '!=', 0)->orderBy('supp_name', 'ASC')->take(100)->get();

        foreach ($arr['productResult'] as $pR)
        {
           $arr['suppResult']=DB::table('supplier')->select('supp_margin')->where('supp_code','=',$pR->prod_supplier_code)->get(); 
        }
        
        $arr["pId"] = $id;
        $arr["dId"] = $dId;
        $arr['sysMasterResult']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','freight')->where('sysm_def_id','=','freight_markup')->get();

        $arr['sysMasterResultDecMUp']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','decoration')->where('sysm_def_id','=','decoration_markup')->get();

        $arr['sysMasterResultLogoSUp']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','logo_setup')->where('sysm_def_id','=','logo_setup_margin')->get();
        //$this->showDefualtDecoration($id);
        $arr['sysMasterResultTaxRate']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','tax')->where('sysm_def_id','=','tax_rate')->get();
        
        

        return view('calculater')->with($arr);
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
        //
    }

    public function decListShow(Request $request)
    {
        
        $arr['productResult'] = DB::table('decoration')->select('deco_print_type', 'deco_name', 'deco_logo_setup_charge')->where('deco_print_type', '=', $request->dId)->where('deco_prod_code', '=', $request->proId)->get();
        $htmlRow="";
        $decRow =0;
        $decTotal=0;
        $setUpTotal=0;
        foreach ($arr['productResult'] as $pR)
        {
            $arr2['productResult2'] = DB::table('decoration_price')->select('decp_price')->where('decp_prod_code', '=', $request->proId)->where('decp_print_type', '=', $request->dId)->first();
            //dd($arr2);
            $htmlRow .=" <tr id=\"editRowId_$decRow\">
                                <th scope=\"row\">$pR->deco_name</th>
                                <td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_$decRow\" value=\"{$arr2['productResult2']->decp_price}\" disabled></td>
                                <td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_$decRow\" value=\"{$pR->deco_logo_setup_charge}\" disabled></td>
                                <td id=\"editColId_$decRow\"><button id=\"edit_$decRow\" onclick=\"editDec($decRow)\">Edit</button></td>
                                <td><button onclick=\"deleteRow($decRow)\">Delete</button></td>
                            </tr>";
            $decRow++;
            $decTotal = $decTotal+ $arr2['productResult2']->decp_price;
            $setUpTotal = $setUpTotal + $pR->deco_logo_setup_charge;

        }
        $htmlRow .=" <input type='hidden' id='decTotalHidden' value='{$decTotal}'> <input type='hidden' id='setUpTotalHidden' value='{$setUpTotal}'>";
//        echo $request->proId;
        //echo "100";
        return response()->json(['success'=>$htmlRow]);
    }

    public function decListShowByDecKey(Request $request) {
        $arr['productResult'] = DB::table('decoration')->select('deco_print_type', 'deco_name', 'deco_logo_setup_charge')->where('deco_print_type', '=', $request->decKey)->get();
        $htmlRow="";
        $decRow =0;
        $decTotal=0;
        $setUpTotal=0;
        foreach ($arr['productResult'] as $pR)
        {
            $arr2['productResult2'] = DB::table('decoration_price')->select('decp_price')->where('decp_print_type', '=', $request->decKey)->first();
            //dd($arr2);
            $htmlRow .=" <tr id=\"editRowId_$decRow\">
                                <th scope=\"row\">$pR->deco_name</th>
                                <td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_$decRow\" value=\"{$arr2['productResult2']->decp_price}\" disabled></td>
                                <td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_$decRow\" value=\"{$pR->deco_logo_setup_charge}\" disabled></td>
                                <td id=\"editColId_$decRow\"><button id=\"edit_$decRow\" onclick=\"editDec($decRow)\">Edit</button></td>
                                <td><button onclick=\"deleteRow($decRow)\">Delete</button></td>
                            </tr>";
            $decRow++;
            $decTotal = $decTotal+ $arr2['productResult2']->decp_price;
            $setUpTotal = $setUpTotal + $pR->deco_logo_setup_charge;

        }
        $htmlRow .=" <input type='hidden' id='decTotalHidden' value='{$decTotal}'> <input type='hidden' id='setUpTotalHidden' value='{$setUpTotal}'>";

        return response()->json(['success'=>$htmlRow]);
    }

}
