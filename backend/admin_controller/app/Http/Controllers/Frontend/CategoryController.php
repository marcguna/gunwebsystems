<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;


class CategoryController extends Controller
{
    public function showMainCate(Request $request)
    {

        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();
            
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        if($request->viewmode!='' && $request->session()->has('pageView'))
        {
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');

        }elseif($request->viewmode!='' && !$request->session()->has('pageView')){
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');
        }
        elseif($request->viewmode=='' && $request->session()->has('pageView')){
            $pageView = $request->session()->get('pageView');
        }else{
            $pageView = "grid";
        }

        if($request->pagesize!='' && $request->session()->has('perPage'))
        {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');

        }elseif($request->pagesize!='' && !$request->session()->has('perPage')){
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        }
        elseif($request->pagesize=='' && $request->session()->has('perPage')){
            $pagination = $request->session()->get('perPage');
        }else{
            $pagination = 12;
        }

        if(isset($request->orderby))
        {
            $sortArr = explode('-', $request->orderby);

            if ($sortArr[1] == "n") {

                if ($sortArr[0] != '' && $request->session()->has('sortName')) {
                    $request->session()->put('sortName', $sortArr[0]);
                    $sortName = $request->session()->get('sortName');

                } elseif ($sortArr[0] != '' && !$request->session()->has('sortName')) {
                    $request->session()->put('sortName', $sortArr[0]);
                    $sortName = $request->session()->get('sortName');
                } elseif ($sortArr[0] == '' && $request->session()->has('sortName')) {
                    $sortName = $request->session()->get('sortName');
                } else {
                    $sortName = "ASC";
                }
            }

        }else{
            $sortName = "ASC";
        }

        if(isset($sortName))
        {

            $TopCate = DB::table('top_level_category as topCate')
                ->join('category_assign','top_cat_id','=','topCate.id')
                ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                ->select('topCate.id as topcateId','topCate.tolc_name','topCate.tolc_image','suco_image','tolc_seo_title','suco_seo_title')
                ->where('tolc_flag','=','1')
                ->groupBy('topCate.id')
                ->orderBy('topCate.tolc_name',$sortName)->paginate($pagination);

        }else{
            $TopCate = DB::table('top_level_category as topCate')
                ->join('category_assign','top_cat_id','=','topCate.id')
                ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                ->select('topCate.id as topcateId','topCate.tolc_name','topCate.tolc_image','suco_image','tolc_seo_title','suco_seo_title')
                ->where('tolc_flag','=','1')
                ->groupBy('topCate.id')
                ->orderBy('topCate.tolc_name','ASC')->paginate($pagination);
        }

        $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        // Disconnect to close idle connection early
        DB::disconnect();
        
        return view('main-category')->with(['subCateList'=>$subCateList,'TopCate'=>$TopCate,'subCate'=>$subCate,'cateInfo'=>$cate,'suppList'=>$suppList]);
    }

    public function showSubCate(Request $request, $id)
    {
        // $breadcrumb = DB::table('top_level_category')
        //               ->select('top_level_category.*','top_level_category.id as topCatBreadId')
        //               ->where('tolc_seo_title','=',$id)
        //               ->first();
                      
              $breadcrumb = DB::table('top_level_category')
                        ->join('category_assign','top_cat_id','=','top_level_category.id')
                        ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                        ->select('top_level_category.*','top_level_category.id as topCatBreadId','subcate.id as subCateId')
                        ->where('tolc_flag','=','1')->where('tolc_seo_title','=',$id)
                        ->first();
                      
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();
            
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        if($request->viewmode!='' && $request->session()->has('pageView'))
        {
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');

        }elseif($request->viewmode!='' && !$request->session()->has('pageView')){
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');
        }
        elseif($request->viewmode=='' && $request->session()->has('pageView')){
            $pageView = $request->session()->get('pageView');
        }else{
            $pageView = "grid";
        }

        if($request->pagesize!='' && $request->session()->has('perPage'))
        {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');

        }elseif($request->pagesize!='' && !$request->session()->has('perPage')){
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        }
        elseif($request->pagesize=='' && $request->session()->has('perPage')){
            $pagination = $request->session()->get('perPage');
        }else{
            $pagination = 12;
        }

        if(isset($request->orderby))
        {
            $sortArr = explode('-', $request->orderby);

            if ($sortArr[1] == "n") {

                if ($sortArr[0] != '' && $request->session()->has('sortName')) {
                    $request->session()->put('sortName', $sortArr[0]);
                    $sortName = $request->session()->get('sortName');

                } elseif ($sortArr[0] != '' && !$request->session()->has('sortName')) {
                    $request->session()->put('sortName', $sortArr[0]);
                    $sortName = $request->session()->get('sortName');
                } elseif ($sortArr[0] == '' && $request->session()->has('sortName')) {
                    $sortName = $request->session()->get('sortName');
                } else {
                    $sortName = "ASC";
                }
            }

        }else{
            $sortName = "ASC";
        }

        if(isset($sortName))
        {

            $subCate = DB::table('top_level_category')
                        ->join('category_assign','top_cat_id','=','top_level_category.id')
                        ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                        ->join('category_and_products','subcate.id','=','catpro_sub_cat_one')
                        ->join('product','prod_product_code','=','catpro_prod_code')
                        ->join('supplier','supp_code','=','prod_supplier_code')
                        ->select('top_cat_id','subcate.id','tolc_name','suco_name','tolc_seo_title','suco_seo_title','suco_image','suco_type','suco_position','prod_supplier_code','prod_image1','supp_code','supp_product_image_path')
                        ->where('tolc_seo_title','=',$id)->where('suco_flag','1')->where('prod_flag','=','1')
                        ->groupBy('subcate.id')
                        ->orderBy('suco_name',$sortName)->paginate($pagination);
        }else{
            $subCate = DB::table('top_level_category')
                        ->join('category_assign','top_cat_id','=','top_level_category.id')
                        ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                        ->join('category_and_products','subcate.id','=','catpro_sub_cat_one')
                        ->join('product','prod_product_code','=','catpro_prod_code')
                        ->join('supplier','supp_code','=','prod_supplier_code')
                        ->select('top_cat_id','subcate.id','tolc_name','suco_name','tolc_seo_title','suco_seo_title','suco_image','suco_type','suco_position','prod_supplier_code','prod_image1','supp_code','supp_product_image_path')
                        ->where('tolc_seo_title','=',$id)->where('suco_flag','1')->where('prod_flag','=','1')
                        ->groupBy('subcate.id')
                        ->orderBy('suco_name','ASC')->paginate($pagination);
        }

         $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
         
        // Disconnect to close idle connection early
        DB::disconnect();

        return view('category')->with(['subCateList'=>$subCateList,'subCate'=>$subCate,'cateInfo'=>$cate,'breadcrumb'=>$breadcrumb,'suppList'=>$suppList]);
    }

}
