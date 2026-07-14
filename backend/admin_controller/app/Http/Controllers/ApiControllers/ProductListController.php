<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;


class ProductListController extends Controller
{

    public function showProductwithCate($id,$mId)
    {
        
        $breadcrumb = DB::table('category_assign')
                      ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                      ->join('top_level_category','top_level_category.id','=','top_cat_id')
                      ->select('tolc_name','top_level_category.id as topCatBreadId','sub_category_one.id as subCateId','suco_name','suco_h1_tag',
                               'suco_h2_tag','tolc_seo_title','suco_seo_title','suco_meta_desci','suco_meta_key')
                      ->where('suco_seo_title','=',$mId)->where('tolc_seo_title','=',$id)
                      ->first();
                      
                      

        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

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

        // Group categories with subcategories
        $categories = [];
        foreach ($TopCate as $row) {
            if (!isset($categories[$row->topcateId])) {
                $categories[$row->topcateId] = [
                    'id'            => $row->topcateId,
                    'tolc_name'     => $row->tolc_name,
                    'tolc_image'    => $row->tolc_image,
                    'tolc_seo_title'=> $row->tolc_seo_title,
                    'sub_categories'=> []
                ];
            }
            $categories[$row->topcateId]['sub_categories'][] = [
                'id'             => $row->subcateId,
                'name'           => $row->suco_name,
                'suco_image'     => $row->suco_image,
                'suco_seo_title' => $row->suco_seo_title
            ];
        }
        $categories = array_values($categories); // reset array keys for Vue

        $pro = DB::table('category_and_products')
            ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
            ->join('product','prod_product_code','=','catpro_prod_code')
            ->join('supplier','supp_code','=','prod_supplier_code')
            ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price',
                     'supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path',
                     DB::raw('LEFT(prod_long_description, 500) as prod_long_description'),
                     'suco_title_tag','suco_h1_tag','suco_h2_tag','suco_meta_desci','suco_meta_key')
            ->where('suco_seo_title','=',$mId)

            ->where(function ($q) {
                $q->where('catpro_flag','=','1')->where('prod_flag', '1')->orWhereNull('prod_flag')
                  ->where('supp_flag','=','1');
            })
            ->groupBy('prod_product_code')
            ->orderBy('supp_seq_no','ASC')->orderBy('product_name','ASC')->orderBy('prod_sorting','ASC')->get();
            

        // Disconnect to close idle connection early
        DB::disconnect();

        if ($pro->isEmpty()) {
            return response()->json(['message' => 'No data found'], 404);
        }

        return response()->json([
            'breadcrumb' => $breadcrumb && isset($breadcrumb) ? $breadcrumb : 'Shop by Category',
            'suppList' => $suppList,
            'categories'     => $categories,
            'pro' => $pro,
            'subCate'     => $subCate
        ]);
    }

}
