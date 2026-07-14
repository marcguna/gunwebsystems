<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\sysmaster;

class SysteMasterController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["sysMaster"] = sysmaster::all();
        return view('backend.system_master.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["sysmasterType"] = sysmaster::where('sysm_flag','1')->groupBy('sysm_val_type')->get();
        return view('backend.system_master.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, sysmaster $sysmaster)
    {
        if($request->sysm_val_type!="None")
        {
            $type = $request->sysm_val_type;
        }else{
            $type = $request->sysm_val_type_new;
        }

        $sysmaster->sysm_val_type  = $type;
        $sysmaster->sysm_def_id    = $request->sysm_def_id;
        $sysmaster->sysm_value     = $request->sysm_value;
        $sysmaster->save();

        return redirect('SysteMasterCount');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(sysmaster $SysteMasterCount)
    {
        $arr["systemMaster"] = $SysteMasterCount;
        $arr["sysmasterType"] = sysmaster::where('sysm_flag','1')->groupBy('sysm_val_type')->get();
        return view('backend.system_master.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, sysmaster $SysteMasterCount)
    {
        // $SysteMasterCount->sysm_val_type  = $request->sysm_val_type;
        // $SysteMasterCount->sysm_def_id    = $request->sysm_def_id;
        
        // dd($request->sysm_val_type,$request->sysm_def_id,$request->sysm_value);
        
        if ($request->sysm_val_type == "Margin" && $request->sysm_def_id == "product_margin" && $request->sysm_value == "ON") {
            
            sysmaster::where('sysm_val_type', "Margin")->where('sysm_def_id', "supplier_margin")
                ->update(['sysm_value' => "OFF"]);
                
            sysmaster::where('sysm_val_type', "Margin")->where('sysm_def_id', "product_margin")
                ->update(['sysm_value' => "ON"]);
                
            return redirect('SysteMasterCount')->with('message','Successfully Updated & Please update the minimum price');
                
        } elseif ($request->sysm_val_type == "Margin" && $request->sysm_def_id == "supplier_margin" && $request->sysm_value == "ON") {
           
            
            sysmaster::where('sysm_val_type', "Margin")->where('sysm_def_id', "product_margin")
                ->update(['sysm_value' => "OFF"]);
                
            sysmaster::where('sysm_val_type', "Margin")->where('sysm_def_id', "supplier_margin")
                ->update(['sysm_value' => "ON"]);
                
            return redirect('SysteMasterCount')->with('message','Successfully Updated & Please update the minimum price');
                
        }else{
            
            $SysteMasterCount->sysm_value     = $request->sysm_value;
            $SysteMasterCount->save();
        }

        return redirect('SysteMasterCount')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        sysmaster::destroy($id);
        return redirect('SysteMasterCount');
    }
}
