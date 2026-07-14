<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

//use Chumper\Zipper\Facades\Zipper;

use ZipArchive;
use File;

class bulkImageController extends Controller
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
        
        $zip = new ZipArchive();
        
        $status = $zip->open($request->file("bulk_upload_image")->getRealPath());
        
        if ($status !== true) {
            
          throw new \Exception($status);
        }
        else{
            
            $fileName = explode('.',$request->file("bulk_upload_image")->getClientOriginalName());
            
            $imageFolder = $request->image_cate;
            $UploadFile = $request->file("bulk_upload_image");
            $new_name = $request->supplier_code;
        
            $storageDestinationPath= public_path('product_images/'.$imageFolder.'/'.$new_name);
       
            if (!\File::exists( $storageDestinationPath)) {
                \File::makeDirectory($storageDestinationPath, 0755, true);
            }
            
            $zip->extractTo($storageDestinationPath);
            $zip->close();
            
            $fromPath = public_path('product_images/'.$imageFolder.'/'.$new_name.'/'.$fileName[0].'/');
            
            $allFiles = File::allFiles($fromPath);
            
            foreach ($allFiles as $files) 
            {
                $file   = pathinfo($files);
                $logDay = str_replace('laravel-', '', $file['filename']);
        
                File::move($fromPath . $file['basename'], $storageDestinationPath . '/' . $file['basename']);
            }
            
            File::deleteDirectory($fromPath);
            
            if($imageFolder=="thum_images")
                $text = "Thumbnail Image";
            else
                $text = "Large Product Image";
            
            return redirect()->back()->with('Succ',$text.' Files Successfully Uploaded');
        }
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
        //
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
