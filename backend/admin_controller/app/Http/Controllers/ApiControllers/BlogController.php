<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

use App\blog;

class BlogController extends Controller
{
    public function BlogContents()
    {
        $blog = blog::where('blog_flag','1')->where('place_holder','=','blog')
            ->orderBy('blog_position','ASC')
            ->get();
    
        return response()->json($blog);
    }
    
    public function blogDetail($id)
    {
        $blogDetail = blog::where('blog_flag','1')->where('place_holder','=','blog')
            ->where('id',$id)
            ->first();
    
        return response()->json($blogDetail);
    }
    
    public function BrandingContents()
    {
        $blog = blog::where('blog_flag','1')->where('place_holder','=','branding')
            ->orderBy('blog_position','ASC')
            ->get();
    
        return response()->json($blog);
    }
    
    public function BrandingDetail($id)
    {
        $blogDetail = blog::where('blog_flag','1')->where('place_holder','=','branding')
            ->where('id',$id)
            ->first();
    
        return response()->json($blogDetail);
    }
}
