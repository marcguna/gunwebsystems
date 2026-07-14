<?php

namespace App\Http\Controllers\ApiControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainSearchBar extends Controller
{
    public function MainSearch(Request $request)
    {
        $search = trim($request->proSearch);
    
        // --------------------------------
        // BASIC PLURAL HANDLING
        // --------------------------------
    
        // Detect product code (contains numbers)
        if (preg_match('/\d/', $search)) {
            $searchValue = $search; // keep exact code
        } else {
        
            // plural handling only for text
            if (substr($search,-3)=='ies' || substr($search,-3)=='IES') {
                $searchValue = substr($search,0,-3);
            } elseif (substr($search,-2)=='es' || substr($search,-2)=='ES') {
                $searchValue = substr($search,0,-2);
            } elseif (substr($search,-1)=='s' || substr($search,-1)=='S') {
                $searchValue = substr($search,0,-1);
            } else {
                $searchValue = $search;
            }
        }
    
        // --------------------------------
        // STEP 1 — SUB CATEGORY SEARCH
        // --------------------------------
    
        $subCategories = DB::table('sub_category_one_view as sc')
    ->leftJoin('category_assign as ca','ca.sub_cat_one_id','=','sc.id')
    ->leftJoin('top_level_category as tc','tc.id','=','ca.top_cat_id')
    ->select(
        'sc.id',
        'sc.suco_name',
        'sc.suco_seo_title',
        DB::raw('COALESCE(MIN(tc.tolc_seo_title), "general") as main_slug')
    )
    ->where('sc.suco_name','LIKE',"%$searchValue%")
    ->where(function($q){
        $q->where('ca.top_cat_id','!=',1)
          ->orWhereNull('ca.top_cat_id');
    })
    ->groupBy('sc.id','sc.suco_name','sc.suco_seo_title')
    ->orderBy('sc.suco_name')
    ->limit(10)
    ->get();
        
        if ($subCategories->count() > 0) {
        
            return response()->json(
                $subCategories->map(function ($row) {
            
                    $mainSlug = $row->main_slug ?? 'general';
            
                    return [
                        'type' => 'subcategory',
                        'text' => $row->suco_name,
                        'href' => "/products-list/{$mainSlug}/{$row->suco_seo_title}"
                    ];
                })
            );
        }
    
        // --------------------------------
        // STEP 2 — PRODUCT SEARCH
        // --------------------------------
    
        $searchValue = strtolower($searchValue);
        
        $products = DB::table('category_and_products as cp')
            ->join('product as p','p.prod_product_code','=','cp.catpro_prod_code')
            ->join('supplier as s','s.supp_code','=','p.prod_supplier_code')
            ->select(
                'p.prod_product_code',
                'p.prod_supplier_code',
                'p.product_name',
                'p.prod_seo_title'
            )
            ->where(function($q) use($searchValue) {
        
                $q->whereRaw('LOWER(p.prod_product_code) LIKE CONCAT("%", ?, "%")', [$searchValue])
                  ->orWhereRaw('LOWER(p.product_name) LIKE CONCAT("%", ?, "%")', [$searchValue]);
        
            })
            ->whereRaw('LOWER(cp.catpro_flag) = "1"')
            ->whereRaw('LOWER(s.supp_flag) = "1"')
            ->whereRaw('LOWER(p.prod_flag) = "1"')
            ->groupBy('p.prod_product_code')
            ->orderBy('s.supp_seq_no','ASC')
            ->orderBy('p.product_name','ASC')
            ->limit(10)
            ->get();
    
        if ($products->count() > 0) {

            return response()->json(
                $products->map(function($row) {
                    return [
                        'type' => 'product',
                        'text' => $row->product_name.' - '.$row->prod_supplier_code,
                        'href' => '/product-detail/'.$row->prod_seo_title
                    ];
                })
            );
        }
    
        // --------------------------------
        // NOTHING FOUND
        // --------------------------------
    
        return response()->json([]);
    }
}