<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Decoration;
use App\Decoration_Price;
use App\product;
use App\supplier;



class SubDecorationController extends Controller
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
        $arr["decoration"] = Decoration::where('deco_is_main_type','0')->get();
        return view('backend.sub_decoration.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["supplier"] = supplier::orderBy('supp_name', 'ASC')->get();
        $arr["decoration"] = Decoration::where('deco_is_main_type','1')->groupBy('deco_print_type')->get();
        return view('backend.sub_decoration.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data=$request->all();
        $decoration=Decoration::create($data)->deco_print_type;

        if(count($request->decp_qty_break_leve)>0)
        {
            foreach ($request->decp_qty_break_leve as $deco=>$v)
            {
                $data2=array
                (
                    'decp_print_type' => $decoration,
                    'decp_prod_code' => $request->deco_prod_code,
                    'decp_supp_code' => $request->deco_supp_code,
                    'decp_qty_break_leve' => $request->decp_qty_break_leve[$deco],
                    'decp_quantity' => $request->decp_quantity[$deco],
                    'decp_price' => $request->decp_price[$deco],
                );
                Decoration_Price::insert($data2);
            }
        }

        return redirect('SubDecorationCont')->with('message','Successfully Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        Decoration_Price::destroy($id);
        return redirect('SubDecorationCont')->with('message','Successfully Deleted');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Decoration $SubDecorationCont)
    {
        //echo $DecorationCont->id;
        //echo $SubDecorationCont->deco_main_type;
        $arr["Decoration"] = $SubDecorationCont;
        $arr["MainDecoration"] = Decoration::where('deco_is_main_type','1')->get();
        $arr["product"] = product::all();
        $arr["supplier"] = supplier::all();
        $arr["Deco_Price"] = Decoration_Price::where('decp_print_type', $SubDecorationCont->deco_print_type)->get();
        $arr["TotCount"] = $arr["Deco_Price"]->count();

        //echo $arr["Deco_Price"];

        return view('backend.sub_decoration.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Decoration $SubDecorationCont)
    {
        $decoration = Decoration::where('id',$SubDecorationCont->id)->update([
            'deco_supp_code' => $request->deco_supp_code,
            'deco_name' => $request->deco_name,
            'deco_logo_setup_charge' => $request->deco_logo_setup_charge,
            'deco_main_type' => $request->deco_main_type,
            'deco_weight_for_sorting' => $request->deco_weight_for_sorting,
            'deco_priority' => $request->deco_priority,
            'deco_is_shown_to_clients' => $request->deco_is_shown_to_clients,
        ]);

        $decoType=Decoration_Price::where('decp_print_type',$request->deco_temp)->get();
        $DecoCount = count($decoType);

        //print_r($wordCount);

        if($DecoCount!='0')
        {
            foreach ($request->decp_qty_break_leve as $DecoPrice => $v)
            {
                $decoPrice = Decoration_Price::where('decp_print_type',$request->deco_temp)->where('id',$request->decop_id[$DecoPrice])->update([
                    'decp_print_type' => $request->deco_print_type,
                    'decp_prod_code' => $request->deco_prod_code,
                    'decp_supp_code' => $request->deco_supp_code,
                    'decp_qty_break_leve' => $request->decp_qty_break_leve[$DecoPrice],
                    'decp_quantity' => $request->decp_quantity[$DecoPrice],
                    'decp_price' => $request->decp_price[$DecoPrice],
                ]);

                //echo $decoPrice;
            }
        }

            foreach ($request->decp_qty_break_leve1 as $deco=>$v)
            {
                if($request->decp_qty_break_leve1[$deco]!='')
                {
                    $data2=array
                    (
                        'decp_print_type' => $request->deco_print_type,
                        'decp_prod_code' => $request->deco_prod_code,
                        'decp_supp_code' => $request->deco_supp_code,
                        'decp_qty_break_leve' => $request->decp_qty_break_leve1[$deco],
                        'decp_quantity' => $request->decp_quantity1[$deco],
                        'decp_price' => $request->decp_price1[$deco],
                    );
                    Decoration_Price::insert($data2);
                }
            }


        return redirect('SubDecorationCont')->with('message','Successfully Updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //echo $id;
        $decoType=Decoration::where('id',$id)->first();
        //echo $decoType->deco_print_type;

        $deleDeco = Decoration_Price::where('decp_print_type',$decoType->deco_print_type);
        $deleDeco->delete();

        Decoration_Price::destroy($decoType->deco_print_type);
        Decoration::destroy($id);

        return redirect('SubDecorationCont')->with('message','Successfully Deleted');

    }

}