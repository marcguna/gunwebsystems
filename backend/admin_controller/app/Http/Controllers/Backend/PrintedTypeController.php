<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\printed_type;

class PrintedTypeController extends Controller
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
        $arr["PrintedType"] = printed_type::all();
        return view('backend.printed_type.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.printed_type.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, printed_type $printed_type)
    {
        $printed_type->printed_type = $request->printed_type;
        $printed_type->save();

        return redirect('PrintedTypeCount')->with('message','Successfully Created');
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
    public function edit(printed_type $PrintedTypeCount)
    {
        $arr["printType"] = $PrintedTypeCount;
        return view('backend.printed_type.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, printed_type $PrintedTypeCount)
    {
        $PrintedTypeCount->printed_type = $request->printed_type;
        $PrintedTypeCount->save();

        return redirect('PrintedTypeCount')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        printed_type::destroy($id);
        return redirect('PrintedTypeCount')->with('message','Successfully Deleted');
    }
}
