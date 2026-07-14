<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;


class SearchListController extends Controller
{

    public function search(Request $request)
    {
        try {
            $suppList = DB::table('supplier')
                ->where('supp_flag', '=', '1')
                ->orderBy('supp_name', 'ASC')
                ->get();
    
            $subCate = sub_category_one::orderBy('suco_name','ASC')->get();
    
            // Fetch top categories + subcategories
            $TopCate = DB::table('top_level_category as topCate')
            ->join('category_assign','top_cat_id','=','topCate.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select(
                'topCate.id as topcateId',
                'topCate.tolc_name',
                'topCate.tolc_image',
                'topCate.tolc_seo_title',
                'subcate.id as subcateId',
                'subcate.suco_name',
                'subcate.suco_image',
                'subcate.suco_seo_title'
            )
            ->where('tolc_flag','=','1')
            ->orderBy('topCate.tolc_name','ASC')
            ->orderBy('subcate.suco_name','ASC')
            ->get();

            $categories = [];
    
            foreach ($TopCate as $row) {
                // Initialize main category
                if (!isset($categories[$row->topcateId])) {
                    $categories[$row->topcateId] = [
                        'id'            => $row->topcateId,
                        'tolc_name'     => $row->tolc_name,
                        'tolc_image'    => $row->tolc_image,
                        'tolc_seo_title'=> $row->tolc_seo_title,
                        'sub_categories'=> []
                    ];
                }
    
                // Add subcategory
                $categories[$row->topcateId]['sub_categories'][] = [
                    'id'             => $row->subcateId,
                    'name'           => $row->suco_name,
                    'suco_image'     => $row->suco_image,
                    'suco_seo_title' => $row->suco_seo_title
                ];
            }
    
            $categories = array_values($categories);
    
            // ✅ Main product query (no $mId here!)
            $query = DB::table('category_and_products')
                ->join('sub_category_one', 'sub_category_one.id', '=', 'catpro_sub_cat_one')
                ->join('product', 'prod_product_code', '=', 'catpro_prod_code')
                ->join('supplier', 'supp_code', '=', 'prod_supplier_code')
                ->select(
                    'prod_product_code',
                    'prod_supplier_code',
                    'product_name',
                    'catpro_sub_cat_one as suco_id',
                    'prod_image1',
                    'prod_from_price',
                    'supp_margin',
                    'prod_supp_margin',
                    'prod_seo_title',
                    'supp_product_image_path',
                    'prod_long_description'
                )
                ->where(function ($q) {
                    $q->where('catpro_flag','=','1')->where('prod_flag', '1')
                      ->orWhereNull('prod_flag');
                    $q->where('supp_flag', '=', '1');
                })
                ->groupBy('prod_product_code')
                ->orderBy('supp_seq_no', 'ASC')
                ->orderBy('product_name', 'ASC')
                ->orderBy('prod_sorting', 'ASC');
    
            // 🔍 Apply filters
            if ($request->search) {
                $query->where('prod_product_code', 'LIKE', "%{$request->search}%")
                      ->orWhere('product_name', 'LIKE', "%{$request->search}%");
            }
    
            if ($request->supplier) {
                $query->where('prod_supplier_code', $request->supplier);
            }
    
            if ($request->subcategory) {
                $query->where('catpro_sub_cat_one', $request->subcategory);
            }
    
            if ($request->min_price !== null && $request->max_price !== null) {
                $query->whereBetween(
                    DB::raw('product.prod_from_price * supplier.supp_margin'),
                    [$request->min_price, $request->max_price]
                );
            }
    
            // ✅ Return final response
            
            return response()->json([
            'suppList'   => $suppList,
                'categories' => $categories,
                'subCate'    => $subCate,
                'pro'        => $query->get(),
        ]);
    
        } catch (\Throwable $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

}
