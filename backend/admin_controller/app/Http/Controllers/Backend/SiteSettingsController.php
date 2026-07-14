<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Http\Request;

use App\Site_Settings;

class SiteSettingsController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       //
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
        $images = \File::allFiles(public_path('site_img'));
        $fileNameArray = [];
        foreach ($images as $file)
        {
                $fileNameArray[] = $file->getFilename();
        
        }
        
        $favimages = \File::allFiles(public_path('site_fav_img'));
        $fileFavNameArray = [];
        foreach ($favimages as $filefav)
        {
                $fileFavNameArray[] = $filefav->getFilename();
        
        }
        
         $arr["SiteSettings"] = Site_Settings::where('id',$id)->first();
         return view('backend.site_settings.view')->with($arr)->with('images',$fileNameArray)->with('favImage',$fileFavNameArray);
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

        if ($request->file('site_logo'))
        {
            $imageName = $this->siteLogo($request);
        }else if($request->siteLogo){
            $imageName = $request->siteLogo;
        }else{
            $imageName = $request->image01;
        }

        if ($request->file('site_fav_logo'))
        {
            $imageName1 = $this->siteFavLogo($request);
        }else if($request->sitefavLogo){
            $imageName1 = $request->sitefavLogo;
        }else{
            $imageName1 = $request->image02;
        }
        
        Site_Settings::where('id', '=', $id)
        ->update([
            'site_name' => $request->site_name,
            'site_abn' => $request->site_abn,
            'site_logo' => $imageName,
            'site_fav_logo' => $imageName1,
            'site_email' => $request->site_email,
            'site_tel_number' => $request->site_tel_number,
            'site_address' => $request->site_address,
            'site_font_family' => $request->site_font_family,
            'site_font_size' => $request->site_font_size,
            'site_font_weight' => $request->site_font_weight,
            'site_font_color' => $request->site_font_color,
            'site_common_color' => $request->site_common_color,
            'site_hf_color' => $request->site_hf_color,
            'site_btn_color' => $request->site_btn_color,
            'site_api_color' => $request->site_api_color,
            'site_th_color' => $request->site_th_color,
            'site_tb_color' => $request->site_tb_color,
            'site_youtube' => $request->site_youtube,
            'site_facebook' => $request->site_facebook,
            'site_linkedIn' => $request->site_linkedIn,
            'site_twitter' => $request->site_twitter,
            'site_instagram' => $request->site_instagram,
            'site_discord' => $request->site_discord,
            'site_snapchat' => $request->site_snapchat,
            'site_tikTok' => $request->site_tikTok,
            'site_pinterest' => $request->site_pinterest,
        ]);
        
        return Redirect::back()->with('message','Successfully Updated !');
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
    
    function siteLogo(request $request)
    {
            $image = $request->file('site_logo');
            $new_name = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path("site_img/"), $new_name);
            $thumimagePath = "site_img/".$new_name;
            return $thumimagePath;
    }

    function siteFavLogo(request $request)
    {
            $image1 = $request->file('site_fav_logo');
            $new_name1 = rand() . '.' . $image1->getClientOriginalExtension();
            $image1->move(public_path("site_fav_img/"), $new_name1);
            $largeImagePath = "site_fav_img/".$new_name1;
            return $largeImagePath;
    }
}
