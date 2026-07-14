<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

use App\banner;
use App\content;
use App\top_level_category;
use App\product;
use App\sysmaster;
use App\client;
use App\webpage;
use App\Site_Settings;

class ApiHomeController extends Controller
{

    public function getHomeData(Request $request)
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
            
        $response["clientLogo"] = banner::where('bann_page', 'Client Logo')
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
        
        $response["HomeSeo"] = webpage::where('webp_page_name', 'home_seo')
            ->where('webp_flag', '1')
            ->first();
            
        $response["ContactUs"] = webpage::where('webp_page_name', 'contact us')
            ->where('webp_flag', '1')
            ->first();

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
                    'icon' => "https://microaustralia.com.au/public/TopCategory/{$item->category_image}",
                    'subcategories' => []
                ];
            }

            $categories[$catId]['subcategories'][] = [
                'tocn' => $item->category_slug,
                'name' => $item->subcategory_name,
                'slug' => $item->subcategory_slug
            ];
        }

        $response["categories"] = array_values($categories); // Reset keys to make it an indexed array

        /* 1️⃣  read the id from header OR query-string */
        $sessionId = $request->header('X-Cart-Session-Id')
                        ?: $request->cookie('cart_session_id')
                        ?: $request->query('cart_session_id');

        // Optional safety check – never trust client input
        if (!$sessionId) {
            \Log::warning('⚠️ Missing session ID');
        }
        

        /* 2️⃣  build the count query */
        $cartCount = 0;
        $cartDetails = []; // <-- FIX: Always define before using it

        if ($sessionId) {
            $cartCount = DB::table('cart')
                ->where('cart_session_id', $sessionId)
                ->distinct('cart_product_code')
                ->count();

            $cartDetails = DB::table('cart')
                           ->leftjoin('product','product.prod_product_code','=','cart_product_code')
                            ->select('cart.*','prod_supplier_code','prod_image1','product_name')
                            ->where('cart_session_id', $sessionId)
                            ->get();
        }

        $response["clientDetails"] = DB::table('clients')
                                     ->leftjoin('country','country.id','=','clie_country')
                                     ->select('clients.*','country.name')->where('clie_flag','=','1')->get();

        /* 4️⃣  Add response data */
        $response['cartCount']   = ['total' => $cartCount];
        $response['cartDetails'] = ['cartDetails' => $cartDetails];
        
        $response['SiteSetting'] = Site_Settings::first();

        DB::disconnect();

        return response()->json($response);
    }

    public function destroy(Request $request, $id)
    {
        $sessionId = $request->header('X-Cart-Session-Id')
            ?: $request->query('cart_session_id');

        if (!$sessionId) {
            return response()->json(['message' => 'Invalid session'], 400);
        }

        DB::table('cart')
            ->where('id', $id)
            ->where('cart_session_id', $sessionId)
            ->delete();

        return response()->json(['message' => 'Item deleted']);
    }

}
