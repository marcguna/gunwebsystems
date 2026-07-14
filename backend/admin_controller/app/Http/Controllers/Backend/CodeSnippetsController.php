<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\CodeSnippets;

class CodeSnippetsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["CodeSnippetsView"] = CodeSnippets::all();
        return view('backend.code_snippets.code_snippets')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.code_snippets.code_snippets');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, CodeSnippets $CodeSnippets)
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
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(CodeSnippets $CodeSnippetsCount)
    {
         $arr["CodeSnippets"] = $CodeSnippetsCount;
         $arr["CodeSnippetsView"] = CodeSnippets::all();
         return view('backend.code_snippets.code_snippets')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, CodeSnippets $CodeSnippetsCount)
    {
        $CodeSnippetsCount->code_snippets_position = $request->code_snippets_position;
        $CodeSnippetsCount->code_snippets = $request->code_snippets;
        $CodeSnippetsCount->save();
        
        return redirect()->route('CodeSnippetsCount.edit',1)->with('message','Successfully Created');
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
