<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Announcement;

class AnnouncementController extends Controller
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
        $arr["Announcement"] = Announcement::all();
        return view('backend.announcement.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.announcement.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Announcement $AnnouncementCount)
    {
            $AnnouncementCount->announcement = $request->announcement;
            $AnnouncementCount->announce_width = $request->announce_width;
            $AnnouncementCount->background_color = $request->background_color;
            $AnnouncementCount->font_family = $request->font_family;
            $AnnouncementCount->font_color = $request->font_color;
            $AnnouncementCount->font_size = $request->font_size;
            if($request->announcement_flag=='Yes')
            $AnnouncementCount->announcement_flag = 1;
            else
            $AnnouncementCount->announcement_flag = 0;
    
            $AnnouncementCount->save();


        return redirect('AnnouncementCount')->with('message','Successfully Created');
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
    public function edit(Announcement $AnnouncementCount)
    {
        $arr["Announcement"] = $AnnouncementCount;
        return view('backend.announcement.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Announcement $AnnouncementCount)
    {
            $AnnouncementCount->announcement = $request->announcement;
            $AnnouncementCount->announce_width = $request->announce_width;
            $AnnouncementCount->background_color = $request->background_color;
            $AnnouncementCount->font_family = $request->font_family;
            $AnnouncementCount->font_color = $request->font_color;
            $AnnouncementCount->font_size = $request->font_size;
            if($request->announcement_flag=='Yes')
            $AnnouncementCount->announcement_flag = 1;
            else
            $AnnouncementCount->announcement_flag = 0;
    
            $AnnouncementCount->save();


        return redirect('AnnouncementCount')->with('message','Successfully Created');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Announcement::destroy($id);
        return redirect('AnnouncementCount')->with('message','Successfully Deleted');
    }
}
