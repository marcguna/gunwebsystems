<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

use App\banner;
use App\content;
use App\top_level_category;
use App\product;
use App\sysmaster;

class FrontHomeController extends Controller
{
    public function showHome()
    {

            $arr["topCateList"] = DB::table('top_level_category as topCate')
                           ->join('category_assign','top_cat_id','=','topCate.id')
                           ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                           ->select('topCate.id as topcateId','topCate.tolc_name','topCate.tolc_image','topCate.tolc_seo_title','suco_image','suco_seo_title')
                           ->where('tolc_display','=','Yes')->where('tolc_flag','1')
                           ->groupBy('topCate.id')
                           ->orderBy('topCate.tolc_position','ASC')->get();


            $arr["Banner"] = banner::where('bann_page','Main Banner')->where('bann_flag','1')->where('bann_active','1')->orderBY('bann_order')->get();
            $arr["footer"] = banner::where('bann_page','Footer Banner')->where('bann_flag','1')->orderBY('bann_order')->get();
            $arr["Content"] = content::where('cont_page_id','About Us')->where('cont_flag','1')->first();
            $arr["Product"] = product::where('prod_new_arrival','1')->where('prod_flag','1')->get()->chunk(3);
            $arr["cookiePopup"] = sysmaster::where('sysm_def_id','Cookie')->first();
            
            // Disconnect to close idle connection early
            DB::disconnect();
            
            return view('index')->with($arr);
    }
    
    public function getHomeData()
    {
        $response = [];
    
        // Top Categories with One Subcategory
        $response["topCateList"] = DB::table('top_level_category as topCate')
            ->join('category_assign', 'top_cat_id', '=', 'topCate.id')
            ->join('sub_category_one as subcate', 'sub_cat_one_id', '=', 'subcate.id')
            ->select(
                'topCate.id as topcateId',
                'topCate.tolc_name',
                'topCate.tolc_image',
                'topCate.tolc_seo_title',
                'suco_image',
                'suco_seo_title'
            )
            ->where('tolc_display', '=', 'Yes')
            ->where('tolc_flag', '1')
            ->groupBy('topCate.id')
            ->orderBy('topCate.tolc_position', 'ASC')
            ->get();
    
        // Special Categories with Subcategory Count
        $response["SpecialCateList"] = DB::table('top_level_category as topCate')
            ->join('category_assign', 'top_cat_id', '=', 'topCate.id')
            ->join('sub_category_one as subcate', 'sub_cat_one_id', '=', 'subcate.id')
            ->select(
                'topCate.id as topcateId',
                'topCate.tolc_name',
                'topCate.tolc_image',
                'topCate.tolc_seo_title',
                DB::raw('COUNT(DISTINCT subcate.id) as subcategory_count')
            )
            ->where('tolc_display', '=', 'Yes')
            ->where('tolc_flag', '1')
            ->groupBy(
                'topCate.id',
                'topCate.tolc_name',
                'topCate.tolc_image',
                'topCate.tolc_seo_title'
            )
            ->orderBy('topCate.tolc_position', 'ASC')
            ->get();
    
        // Banners & Other Data
        $response["Banner"] = banner::where('bann_page', 'Main Banner')
            ->where('bann_flag', '1')
            ->where('bann_active', '1')
            ->orderBy('bann_order')
            ->get();
    
        $response["footer"] = banner::where('bann_page', 'Footer Banner')
            ->where('bann_flag', '1')
            ->orderBy('bann_order')
            ->get();
    
        $response["Content"] = content::where('cont_page_id', 'About Us')
            ->where('cont_flag', '1')
            ->first();
    
        $response["Product"] = product::where('prod_new_arrival', '1')
            ->where('prod_flag', '1')
            ->get();
    
        $response["cookiePopup"] = sysmaster::where('sysm_def_id', 'Cookie')->first();
    
        // Build Dynamic Menu Categories
        $rawCategories = DB::table('top_level_category')
            ->join('category_assign', 'top_cat_id', '=', 'top_level_category.id')
            ->join('sub_category_one as subcate', 'sub_cat_one_id', '=', 'subcate.id')
            ->select(
                'top_cat_id',
                'top_level_category.tolc_name as category_name',
                'top_level_category.tolc_seo_title as category_slug',
                'top_level_category.tolc_image as category_image',
                'subcate.suco_name as subcategory_name',
                'subcate.suco_seo_title as subcategory_slug'
            )
            ->where('tolc_flag', '=', '1')
            ->orderBy('tolc_position')
            ->orderBy('top_level_category.tolc_name')
            ->orderBy('subcate.suco_name')
            ->get();
    
        // Group and Format Categories
        $categories = [];
    
        foreach ($rawCategories as $item) {
            $catId = $item->top_cat_id;
    
            if (!isset($categories[$catId])) {
                $categories[$catId] = [
                    'name' => $item->category_name,
                    'slug' => $item->category_slug,
                    'icon' => "https://promowebsites.com.au/public/TopCategory/{$item->category_image}",
                    'subcategories' => []
                ];
            }
    
            $categories[$catId]['subcategories'][] = [
                'name' => $item->subcategory_name,
                'slug' => $item->subcategory_slug
            ];
        }
    
        $response["categories"] = array_values($categories); // Reset keys to make it an indexed array
    
        DB::disconnect();
    
        return response()->json($response);
    }


}
