<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;

use App\long_description;
use App\supplier;

class longDescriptionController extends Controller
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
        $arr["longDescp"] = long_description::all();
        return view('backend.longDescription.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["supplier"] = supplier::all();
        return view('backend.longDescription.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,long_description $longDescipCount)
    {
        
        if(count($request->keywords)>0)
        {
            foreach ($request->keywords as $longDescp=>$v)
            {
                $data=array
                (
                    'supplier' => $request->supplier_code,
                    'delimiter' => $request->keywords[$longDescp],
                    'fontSize' => $request->fontSize[$longDescp],
                    'fontFamily' => $request->fontFamily[$longDescp],
                    'fontColor' => $request->fontColor[$longDescp],
                    'fontWeigh' => $request->fontWieght[$longDescp],
                    'lineBreak' => $request->lineBreak[$longDescp],
                );
                long_description::insert($data);
            }
        }
      
        return redirect('longDescipCount')->with('message','Successfully Created');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //select sql with id
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(long_description $longDescipCount)
    {
        $arr["longDesc"] = $longDescipCount;
        $arr["supplier"] = supplier::all();
        return view('backend.longDescription.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, long_description $longDescipCount)
    {
        $longDescipCount->supplier   =  $request->supplier_code;
        $longDescipCount->delimiter  =  $request->keywords_1;
        $longDescipCount->fontSize   =  $request->fontSize_1;
        $longDescipCount->fontFamily =  $request->fontFamily_1;
        $longDescipCount->fontColor  =  $request->fontColor_1;
        $longDescipCount->fontWeigh  =  $request->fontWieght_1;
        $longDescipCount->lineBreak  =  $request->lineBreak_1;
        
        $longDescipCount->save();
        
        if(count($request->keywords)>0)
        {
            foreach ($request->keywords as $longDescp=>$v)
            {
                if($request->keywords[$longDescp] !='')
                {
                        $data=array
                        (
                            'supplier' => $request->supplier_code,
                            'delimiter' => $request->keywords[$longDescp],
                            'fontSize' => $request->fontSize[$longDescp],
                            'fontFamily' => $request->fontFamily[$longDescp],
                            'fontColor' => $request->fontColor[$longDescp],
                            'fontWeigh' => $request->fontWieght[$longDescp],
                            'lineBreak' => $request->lineBreak[$longDescp],
                        );
                    
                    long_description::insert($data);
                }
                
            }
        }

        return redirect('longDescipCount')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        // Delete sql
        long_description::destroy($id);
        return redirect('longDescipCount')->with('message','Successfully Deleted');
    }

    
}
