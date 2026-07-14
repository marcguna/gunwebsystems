<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\banner;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Redirect;

class bannerController extends Controller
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
        $arr["bannerList"] = banner::all();
        return view('backend.banner.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //insert form ui
        return view('backend.banner.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request,banner $BannerCont)
    {
        //insert sql
        $BannerCont->bann_title = $request->bann_title;
        $BannerCont->bann_description = $request->bann_description;
        $BannerCont->bann_link = $request->bann_link;
        $BannerCont->bann_page = $request->bann_page;
        $BannerCont->bann_alt_tag = $request->bann_alt_tagbannerAltTag;
        $BannerCont->bann_order = $request->bann_order;
        $BannerCont->bann_flag = 1;

        //Before upload checking client selected the banner or not
        if ($request->file('bann_file_name')) {
            $imageName = $this->upload($request);
            $BannerCont->bann_file_name = $imageName;
        }

        $BannerCont->save();

        return redirect('BannerCont')->with('message','Successfully Created');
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
    public function edit(banner $BannerCont)
    {
        $arr["banner"] = $BannerCont;
        return view('backend.banner.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, banner $BannerCont)
    {
        //Update sql
        $BannerCont->bann_title = $request->bann_title;
        $BannerCont->bann_description = $request->bann_description;
        $BannerCont->bann_link = $request->bann_link;
        $BannerCont->bann_page = $request->bann_page;
        $BannerCont->bann_alt_tag = $request->bann_alt_tagbannerAltTag;
        $BannerCont->bann_order = $request->bann_order;
        $BannerCont->bann_flag = 1;

        //Before upload checking client selected the banner or not
        if ($request->file('bann_file_name')) {
            $imageName = $this->upload($request);
            $BannerCont->bann_file_name = $imageName;
        }

        $BannerCont->save();


        return redirect('BannerCont')->with('message','Successfully Updated');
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
        banner::destroy($id);
        return redirect('BannerCont')->with('message','Successfully Deleted');
    }

    function upload(request $request)
    {

        $image = $request->file('bann_file_name');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("banner"), $new_name);
        return $new_name;

    }
    
    public function bannerDisplay(Request $request)
    {
        //  echo $request->mode;
        //  echo $request->prodCode;
        
        if($request->input('mode')=="true")
        {
            $mode = "1";
        }else{
            $mode = "0";
        }
        
        banner::where('id',$request->input('bannId'))->update
                ([
                    'bann_active' => $mode
                ]);
                
                echo $mode;
    }
}
