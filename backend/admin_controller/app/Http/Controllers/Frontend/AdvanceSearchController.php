<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;
use App\sysmaster;


class AdvanceSearchController extends Controller
{
    public function AdvanceSearch()
    {
        
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();
            
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();
        $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        $suppList01 = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();
        $subCate01 = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        $subCateList01 = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        $topCate = top_level_category::where('tolc_flag','1')->orderBy('tolc_name')->get();
        
        // Disconnect to close idle connection early
        DB::disconnect();
        
        return view('advance_search')->with(['subCateList'=>$subCateList,'subCate'=>$subCate,'cateInfo'=>$cate,'suppList'=>$suppList,'subCateList01'=>$subCateList01,'subCate01'=>$subCate01,'suppList01'=>$suppList01,'topCate'=>$topCate]);
    }
    
    public function AdvanceSearchResult(Request $request)
    {
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();
    
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();
        $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
    
        // Handle pagination session
        if ($request->pagesize != '' && $request->session()->has('perPage')) {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        } elseif ($request->pagesize != '' && !$request->session()->has('perPage')) {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        } elseif ($request->pagesize == '' && $request->session()->has('perPage')) {
            $pagination = $request->session()->get('perPage');
        } else {
            $pagination = 12;
        }
    
        // Subquery for maximum quantity per product
        $maxQuantities = DB::table('quantity_break')
            ->select('quab_product_code', DB::raw('MAX(quab_quantity) as max_qty'))
            ->groupBy('quab_product_code');
    
        $catePro = DB::table('product')
            ->join('category_and_products', 'catpro_prod_code', '=', 'prod_product_code')
            ->joinSub($maxQuantities, 'max_quab', function ($join) {
                $join->on('product.prod_product_code', '=', 'max_quab.quab_product_code');
            })
            ->join('quantity_break', function ($join) {
                $join->on('quantity_break.quab_product_code', '=', 'max_quab.quab_product_code')
                     ->on('quantity_break.quab_quantity', '=', 'max_quab.max_qty');
            })
            ->join('supplier','supp_code','=','prod_supplier_code')
            ->select(
                'prod_product_code',
                'prod_supplier_code',
                'product_name',
                'prod_image1',
                'prod_from_price',
                'quab_quantity',
                'supp_margin',
                'prod_supp_margin',
                'prod_seo_title',
                'supp_product_image_path'
            )
            ->where('supp_flag','=','1')
            ->groupBy('prod_product_code');
    
        // Search filters
        if (!empty($request->proName)) {
            $searchValue = $request->proName;
            $searchValue1 = $searchValue."_";
    
            if (preg_match('/(ies|ES|es|S)$/', $request->proName)) {
                if (substr($request->proName, -3) == 'ies' || substr($request->proName, -3) == 'IES') {
                    $searchValue = substr($request->proName, 0, -3);
                } elseif (substr($request->proName, -2) == 'es' || substr($request->proName, -2) == 'ES') {
                    $searchValue = substr($request->proName, 0, -2);
                } elseif (substr($request->proName, -1) == 's' || substr($request->proName, -1) == 'S') {
                    $searchValue = substr($request->proName, 0, -1);
                }
            }
    
            $catePro = $catePro->where(function ($query) use ($searchValue, $searchValue1) {
                $query->where('product_name', 'like', "%$searchValue%")
                      ->orWhere('prod_long_description', 'LIKE', "%$searchValue%");
            });
        }
    
        if (!empty($request->gender)) {
            if ($request->gender == 'Youth and Kids') {
                $catePro = $catePro->where(function ($query) {
                    $query->where('product_name', 'like', '%youth%')
                          ->orWhere('prod_long_description', 'LIKE', '%youth%');
                })->orWhere(function ($query) {
                    $query->where('prod_short_description', 'like', '%kids%')
                          ->orWhere('prod_long_description', 'LIKE', '%kids%');
                });
            } elseif ($request->gender == 'Mens') {
                $catePro = $catePro->where(function ($query) {
                    $query->where(function ($query) {
                        $query->where('product_name', 'like', '%mens%')
                              ->orWhere('prod_long_description', 'like', '%mens%');
                    })->orWhere(function ($query) {
                        $query->where('product_name', 'like', '%male%')
                              ->orWhere('prod_long_description', 'like', '%male%');
                    });
                });
            } elseif ($request->gender == 'Womens') {
                $catePro = $catePro->where(function ($query) {
                    $query->where(function ($query) {
                        $query->where('product_name', 'like', '%womens%')
                              ->orWhere('prod_long_description', 'like', '%womens%');
                    })->orWhere(function ($query) {
                        $query->where('product_name', 'like', '%ladies%')
                              ->orWhere('prod_long_description', 'like', '%ladies%');
                    });
                });
            } else {
                $catePro = $catePro->where(function ($query) use ($request) {
                    $query->where('product_name', 'like', "%{$request->gender}%")
                          ->orWhere('prod_long_description', 'LIKE', "%{$request->gender}%");
                });
            }
        }
    
        if (!empty($request->colour)) {
            $catePro = $catePro->where(function ($query) use ($request) {
                $query->where('product_name', 'like', "%{$request->colour}%")
                      ->orWhere('prod_long_description', 'LIKE', "%{$request->colour}%");
            });
        }
    
        if (!empty($request->subCate)) {
            $catePro = $catePro->where('catpro_sub_cat_one', '=', $request->subCate);
        }
    
        if (!empty($request->suppCode)) {
            $catePro = $catePro->where('prod_supplier_code', '=', $request->suppCode);
        }
    
        $catePro = $catePro->paginate($pagination);
    
        $catePro->appends([
            'proName' => $request->proName,
            'subCate' => $request->subCate,
            'suppCode' => $request->suppCode,
            'gender' => $request->gender,
            'colour' => $request->colour,
        ]);
    
        $sysfromPrice = sysmaster::where('sysm_def_id', 'from_price')->first();
        $subCateList = sub_category_one::where('suco_flag', '1')->orderBy('suco_name')->get();
    
        DB::disconnect();
    
        return view('advance_search_result')->with([
            'subCateList' => $subCateList,
            'pro' => $catePro,
            'subCate' => $subCate,
            'cateInfo' => $cate,
            'sysfromPrice' => $sysfromPrice,
            'suppList' => $suppList
        ]);
    }
}