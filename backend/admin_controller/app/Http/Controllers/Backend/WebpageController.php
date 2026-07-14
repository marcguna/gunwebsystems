<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use App\webpage;
use Illuminate\Support\Facades\Storage;

class WebpageController extends Controller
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
        $arr["webpage"] = webpage::all();
        return view('backend.webpage.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.webpage.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, webpage $webpage)
    {
        $webpage->webp_page_name = strtolower($request->webp_page_name);
        $webpage->webp_link = $request->webp_link;
        $webpage->webp_content = $request->webp_content;

        $webpage->webp_generate_link = $request->webp_generate_link;
        $webpage->webp_page_title = $request->webp_page_title;
        $webpage->webp_h1_tag = $request->webp_h1_tag;
        $webpage->webp_h2_tag = $request->webp_h2_tag;
        $webpage->webp_meta_tag = $request->webp_meta_tag;
        $webpage->webp_meta_data = $request->webp_meta_data;
        $webpage->webp_page_position = $request->webp_page_position;

        $webpage->save();

        return redirect('WebpageCont')->with('message','Successfully Created');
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
    public function edit(webpage $WebpageCont)
    {
        $arr["webpage"] = $WebpageCont;
        return view('backend.webpage.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, webpage $WebpageCont)
    {
        $WebpageCont->webp_page_name = strtolower($request->webp_page_name);
        $WebpageCont->webp_link = $request->webp_link;
        $WebpageCont->webp_content = $request->webp_content;

        $WebpageCont->webp_generate_link = $request->webp_generate_link;
        
        $WebpageCont->webp_page_title = $request->webp_page_title;
        $WebpageCont->webp_h1_tag = $request->webp_h1_tag;
        $WebpageCont->webp_h2_tag = $request->webp_h2_tag;
        $WebpageCont->webp_meta_tag = $request->webp_meta_tag;
        $WebpageCont->webp_meta_data = $request->webp_meta_data;
        $WebpageCont->webp_page_position = $request->webp_page_position;

        $WebpageCont->save();

        return redirect('WebpageCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        webpage::destroy($id);
        return redirect('WebpageCont')->with('message','Successfully Deleted');
    }

    public function ImageUpload(Request $request)
    {
        try {
            if (!$request->hasFile('file')) {
                \Log::error('No file received');
                return response()->json(['error' => 'No file uploaded'], 400);
            }
    
            $image = $request->file('file');
    
            \Log::info('File received: ' . $image->getClientOriginalName());
    
            $new_name = time() . '_' . rand(1000,9999) . '.' . $image->getClientOriginalExtension();
    
            $destinationPath = public_path('webpage_images');
    
            // Ensure folder exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
    
            $image->move($destinationPath, $new_name);
    
            $url = url('public/webpage_images/' . $new_name);
    
            \Log::info('Image uploaded successfully: ' . $url);
    
            return response()->json([
                'location' => $url
            ]);
    
        } catch (\Exception $e) {
            \Log::error('Upload Error: ' . $e->getMessage());
    
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

}