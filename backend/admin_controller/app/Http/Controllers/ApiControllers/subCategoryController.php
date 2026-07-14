<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;


class subCategoryController extends Controller
{

    public function showSubCate($id)
    {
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

        // Get category name for banner/title
        $cat = DB::table('top_level_category')
            ->where('tolc_seo_title', $id)
            ->select('tolc_name')
            ->first();

        // Fetch subcategories (with possible products/suppliers)
        $query = DB::table('top_level_category')
            ->join('category_assign', 'top_cat_id', '=', 'top_level_category.id')
            ->join('sub_category_one as subcate', 'sub_cat_one_id', '=', 'subcate.id')
            ->leftJoin('category_and_products', 'subcate.id', '=', 'catpro_sub_cat_one')
            ->leftJoin('product', 'prod_product_code', '=', 'catpro_prod_code')
            ->leftJoin('supplier', 'supp_code', '=', 'prod_supplier_code')
            ->select(
                'top_cat_id',
                'subcate.id',
                'tolc_name',
                'suco_name',
                'tolc_seo_title',
                'tolc_title_tag','tolc_h1_tag','tolc_h2_tag','tolc_meta_desci','tolc_meta_key',
                'suco_seo_title',
                'suco_image',
                'suco_type',
                'suco_position',
                'prod_supplier_code',
                'prod_image1',
                'supp_code',
                'supp_product_image_path'
            )
            ->where('tolc_seo_title', '=', $id)
            ->where('suco_flag', '1')
            ->where(function ($q) {
                $q->where('prod_flag', '1')->orWhereNull('prod_flag');
            })
            ->groupBy('subcate.id')
            ->orderBy('suco_name', 'ASC');

        $subCate = $query->get();

        if ($subCate->isEmpty()) {
            return response()->json(['message' => 'No data found'], 404);
        }
        
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        $subCateList = sub_category_one::orderBy('suco_name','ASC')->get();

        // ✅ match the shape Vue is using
        return response()->json([
            'categories'     => $categories,
            'subcategories'  => $subCate,
            'category_name'  => $cat && isset($cat->tolc_name) ? $cat->tolc_name : 'Shop by Category',
            'suppList' => $suppList,
            'subCateList'     => $subCateList
        ]);
    }

}
