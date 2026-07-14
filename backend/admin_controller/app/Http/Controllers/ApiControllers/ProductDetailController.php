<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;


class ProductDetailController extends Controller
{

    public function productDetail($id)
    {

        $breadcrumb = DB::table('category_and_products')
            ->join('product','prod_product_code','=','catpro_prod_code')
            ->join('category_assign','sub_cat_one_id','=','catpro_sub_cat_one')
            ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
            ->select('suco_name','product_name')
            ->where('prod_flag','=','1')->where('prod_seo_title','=',$id)
            ->first();

        $product = DB::table('product')
            ->join('supplier','supp_code','=','prod_supplier_code')
            ->select('product.*','supplier.supp_margin','supplier.supp_buy_now','supplier.supp_name','supplier.supp_decoration_type','supp_product_image_path')
            ->where('prod_flag','=','1')->where('prod_seo_title','=',$id)
            ->first();

        $qtyDetail =  DB::table('quantity_break')
            ->select('quantity_break.*')
            ->where('quab_product_code',$product->prod_product_code)
            ->where('quab_quantity','!=','0')->get();

        $DecorationAPI = ["data" => []];
        $productCodeOnly = explode("_", $product->prod_product_code);

        // Local decoration list (DB only) — no HTTP
        if ($product->supp_decoration_type == "common") {
            $local_dec_list_all = array();
            $array_index = 0;
            $myArray = explode(',', $product->prod_decoration_type);
            $local_dec_list = DB::table('decoration')
                ->select('deco_print_type','deco_name','deco_main_type', 'deco_logo_setup_charge')
                ->whereIn('deco_main_type', $myArray)
                ->get();

            $printTypes = collect($local_dec_list)->pluck('deco_print_type')->filter()->all();
            $allPrices = empty($printTypes)
                ? collect()
                : DB::table('decoration_price')
                    ->select('decp_print_type', 'decp_quantity', 'decp_price')
                    ->whereIn('decp_print_type', $printTypes)
                    ->get()
                    ->groupBy('decp_print_type');

            foreach ($local_dec_list as $value) {
                $local_dec_list_all[$array_index]["main_decoration"] = $value->deco_main_type;
                $local_dec_list_all[$array_index]["decoration_code"] = $value->deco_print_type;
                $local_dec_list_all[$array_index]["decoration_name"] = $value->deco_name;
                $local_dec_list_all[$array_index]["setup_change"] = $value->deco_logo_setup_charge;

                $array_index_sub = 1;
                foreach ($allPrices->get($value->deco_print_type, collect()) as $value_1) {
                    $local_dec_list_all[$array_index]["q".$array_index_sub] = $value_1->decp_quantity;
                    $local_dec_list_all[$array_index]["p".$array_index_sub] = $value_1->decp_price;
                    $array_index_sub++;
                }
                $array_index++;
            }
            $DecorationAPI["data"] = $local_dec_list_all;
        }

        // Parallel external HTTP: alt images, stock, spec, catwalk (+ decoration API when needed)
        $responses = Http::pool(function ($pool) use ($product, $productCodeOnly) {
            $calls = [
                $pool->as('alt')->withHeaders(['accept' => 'application/json'])
                    ->get('http://dataprocess.gwspromoweb.com.au/SearchableDB/restAPI/newAlternativeImageRead.php?pro_code='.$product->prod_product_code),
                $pool->as('stock')->post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/stock/index.php', [
                    'supplier' => $product->prod_supplier_code,
                    'product_code' => $product->prod_product_code,
                ]),
                $pool->as('spec')->post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/specsheet/index.php', [
                    'request_type' => 'specsheet',
                    'supplier' => $product->prod_supplier_code,
                    'product_code' => $product->prod_product_code,
                ]),
                $pool->as('catwalk')->post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/catWalkVideo/index.php', [
                    'request_type' => 'specsheet',
                    'supplier' => $product->prod_supplier_code,
                    'product_code' => $product->prod_product_code,
                ]),
            ];

            if ($product->supp_decoration_type == "api") {
                $calls[] = $pool->as('decoration')->withHeaders(['accept' => 'application/json'])
                    ->post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/decoration/index.php', [
                        'accessKey' => '68/3tCL45wWA.=mFDKZQB:fgD9:z?:vE73',
                        'data' => [
                            'supplier' => $product->prod_supplier_code,
                            'product_code' => $productCodeOnly[0],
                            'tester' => 'localhosttestingdecorationapi',
                        ]
                    ]);
            }

            return $calls;
        });

        if ($product->supp_decoration_type == "api") {
            $DecorationAPI = (isset($responses['decoration']) && $responses['decoration']->successful())
                ? ($responses['decoration']->json() ?: ["data" => []])
                : ["data" => []];
            if (($DecorationAPI["data"] ?? null) == "No Data Found") {
                $DecorationAPI["data"] = array();
            }
        }

        $alternativeViewList = (isset($responses['alt']) && $responses['alt']->successful())
            ? ($responses['alt']->json() ?: [])
            : [];

        $newAlternativeImage = "";
        if (isset($alternativeViewList["Result"][0]["final"]) && $alternativeViewList["Result"][0]["final"] == "productFound") {
            $newAlternativeImage = json_encode($alternativeViewList["Result"][0]["imges"]);
        }

        $prodStockCount = (isset($responses['stock']) && $responses['stock']->successful())
            ? ($responses['stock']->json() ?: [])
            : [];
        $prodSpecSheet = (isset($responses['spec']) && $responses['spec']->successful())
            ? ($responses['spec']->json() ?: [])
            : [];
        $CatWalkResp = (isset($responses['catwalk']) && $responses['catwalk']->successful())
            ? ($responses['catwalk']->json() ?: [])
            : [];

        $stock = $prodStockCount['stocker'] ?? null;
        $proSheet = $prodSpecSheet["specsheet"] ?? null;
        $CatWalk = $CatWalkResp["catWalkVideo"] ?? null;

        return response()->json([
            'breadcrumb' => $breadcrumb ? $breadcrumb : 'Shop by Category',
            'product' => $product,
            'qtyDetail' => $qtyDetail,
            'newAlternativeImage' => $newAlternativeImage,
            'Decoration' => $DecorationAPI["data"] ?? [],
            'prodStockCount' => $stock,
            'prodSpecSheet' => $proSheet,
            'CatWalk' => $CatWalk
        ]);
    }

}
