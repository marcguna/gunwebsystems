<?php

namespace App\Http\Controllers\Frontend;

use App\sub_category_one;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\blog;


class BlogController extends Controller
{
    public function BlogContents()
    {
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('suco_name','ASC')
            ->get();

        $blog = blog::where('blog_flag','1')->orderBy('blog_position','ASC')->get();

        $subCate = sub_category_one::all();

        return view('blog')->with(['blog'=>$blog,'cateInfo'=>$cate,'subCateList'=>$subCate]);
    }

    public function blogDetail($id)
    {
        $blogDetail = blog::where('blog_flag','1')->where('id',$id)->first();
        return view('blog_detail')->with(['blogDetail'=>$blogDetail]);
    }
}
