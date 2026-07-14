<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\content;

class ContentController extends Controller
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
        $arr["content"] = content::all();
        return view('backend.content.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.content.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, content $content)
    {
        $content->cont_page_id = $request->cont_page_id;
        $content->cont_block_name = $request->cont_block_name;
        $content->cont_content_area = $request->cont_content_area;
        $content->cont_block_possition = $request->cont_block_possition;
        $content->cont_page_type = $request->cont_page_type;
        $content->save();

        return redirect('ContentCont')->with('message','Successfully Created');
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
    public function edit(content $ContentCont)
    {
        $arr['content'] = $ContentCont;
        return view('backend.content.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, content $ContentCont)
    {
        $ContentCont->cont_page_id = $request->cont_page_id;
        $ContentCont->cont_block_name = $request->cont_block_name;
        $ContentCont->cont_content_area = $request->cont_content_area;
        $ContentCont->cont_block_possition = $request->cont_block_possition;
        $ContentCont->cont_page_type = $request->cont_page_type;
        $ContentCont->save();

        return redirect('ContentCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        content::destroy($id);
        return redirect('ContentCont')->with('message','Successfully Deleted');
    }

    public function ImageUpload(Request $request)
    {
        $image = $request->file('file');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $path= url('public/ContentImages').'/'.$new_name;
        $image->move(public_path("ContentImages"), $new_name);
        return response()->json(['location' => $path]);
    }
}
