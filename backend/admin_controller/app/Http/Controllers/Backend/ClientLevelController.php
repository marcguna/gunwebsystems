<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\client_level;
use Illuminate\Support\Facades\Redirect;

class ClientLevelController extends Controller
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
        $arr["clientLevelList"] = client_level::all();
        return view('backend.client_level.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.client_level.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,client_level $client_level)
    {
        //Search for duplicate ID
        $result= client_level::where('clil_id', $request->clil_id)->first();

        if ($result)
            return Redirect::back()->with('message','Client Level ID exist');


        $client_level->clil_id = $request->clil_id;
        $client_level->clil_level = $request->clil_level;
        $client_level->clil_discuont = $request->clil_discuont;



        $client_level->save();
        return redirect('ClientLevelCont')->with('message','Successfully Created');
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
    public function edit(client_level $ClientLevelCont)
    {
        $arr["client_level"] = $ClientLevelCont;
        return view('backend.client_level.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,client_level $ClientLevelCont)
    {
        //Search for duplicate ID
//        $result= client_level::where('clil_id', $request->clil_id)->first();
//
//        if ($result)
//            return Redirect::back()->with('message','Client Level ID exist');


        //$ClientLevelCont->clil_id = $request->clil_id;
        $ClientLevelCont->clil_level = $request->clil_level;
        $ClientLevelCont->clil_discuont = $request->clil_discuont;



        $ClientLevelCont->save();
        return redirect('ClientLevelCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Request $request,client_level $ClientLevelCont)
    {
        client_level::where('id','=',$ClientLevelCont->id)->delete();
        return redirect('ClientLevelCont')->with('message','Successfully Deleted');
    }
}
