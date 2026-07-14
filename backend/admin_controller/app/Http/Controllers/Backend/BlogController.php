<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;

use App\blog;

class BlogController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["blog"] = blog::all();
        return view('backend.blog.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["PlaceHolder"] = blog::groupBy('place_holder')->get();
        return view('backend.blog.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, Blog $blog)
    {
        $blog->blog_name     = $request->blog_name;
        $blog->blog_heading  = $request->blog_heading;
        $blog->place_holder  = $request->place_holder;
        $blog->blog_content  = $request->blog_content;
        $blog->blog_position = $request->blog_position;

        if ($request->file('blog_thum_image')) {
            $imageName = $this->uploadBlogthum($request);
            $blog->blog_thum_image = $imageName;
        }

        if ($request->file('blog_large_image')) {
            $imageName = $this->uploadBlogLarge($request);
            $blog->blog_large_image = $imageName;
        }
        $blog->blog_h1_tag = $request->blog_h1_tag;
        $blog->blog_h2_tag = $request->blog_h2_tag;
        $blog->blog_mete_desc = $request->blog_mete_desc;
        $blog->blog_meta_key = $request->blog_meta_key;
        $blog->blog_slug = Str::slug($request->blog_name, '_');

        $blog->save();

        return redirect('BlogCount')->with('message','Successfully Blog Created');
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
    public function edit(Blog $BlogCount)
    {
        $arr["Blog"] = $BlogCount;
        $arr["PlaceHolder"] = blog::groupBy('place_holder')->get();
        return view('backend.blog.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Blog $BlogCount)
    {
        $BlogCount->blog_name     = $request->blog_name;
        $BlogCount->blog_heading  = $request->blog_heading;
        $BlogCount->place_holder  = $request->place_holder;
        $BlogCount->blog_content  = $request->blog_content;
        $BlogCount->blog_position = $request->blog_position;

        if ($request->file('blog_thum_image')) {
            $imageName = $this->uploadBlogthum($request);
            $BlogCount->blog_thum_image = $imageName;
        }

        if ($request->file('blog_large_image')) {
            $imageName = $this->uploadBlogLarge($request);
            $BlogCount->blog_large_image = $imageName;
        }
        $BlogCount->blog_h1_tag = $request->blog_h1_tag;
        $BlogCount->blog_h2_tag = $request->blog_h2_tag;
        $BlogCount->blog_mete_desc = $request->blog_mete_desc;
        $BlogCount->blog_meta_key = $request->blog_meta_key;
        $BlogCount->blog_slug = Str::slug($request->blog_name, '_');

        $BlogCount->save();

        return redirect('BlogCount')->with('message','Successfully Blog Updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        blog::destroy($id);
        return redirect('BlogCount')->with('message','Successfully Blog Deleted');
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
    
            $destinationPath = public_path('Blog/BlogImages');
    
            // Ensure folder exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0777, true);
            }
    
            $image->move($destinationPath, $new_name);
    
            $url = url('public/Blog/BlogImages/' . $new_name);
    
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

    function uploadBlogthum(request $request)
    {
        $image = $request->file('blog_thum_image');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("Blog/blog_thum_image"), $new_name);
        return $new_name;
    }

    function uploadBlogLarge(request $request)
    {
        $image = $request->file('blog_large_image');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("Blog/blog_large_image"), $new_name);
        return $new_name;
    }
    
    public function BlogHideNow(Request $request)
    {
        if($request->input('mode')=="true")
        {
            $mode = "1";
        }else{
            $mode = "0";
        }
        
        blog::where('id',$request->input('blogId'))->update
                ([
                    'blog_flag' => $mode
                ]);
                
                echo $mode;
    }
}
