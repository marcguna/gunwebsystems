<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;
use App\webpage;


class MainCategoryController extends Controller
{

    public function showMainCate(Request $request)
    {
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
        
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        $subCate = sub_category_one::orderBy('suco_name','ASC')->get();
        
        $MainCateSeo = webpage::where('webp_page_name', 'main_category_seo')
                                    ->where('webp_flag', '1')
                                    ->first();

        DB::disconnect();

        return response()->json([
            'categories' => $categories,
            'suppList' => $suppList,
            'subCate'     => $subCate,
            'MainCateSeo' => $MainCateSeo
        ]);
    }

}
