<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainSearchBar extends Controller
{
    public function MainSearch(Request $request)
    {
        if(substr($request->proSearch,-1)=='s' or substr($request->proSearch,-1)=='S')
        {
            $searchValue  = substr($request->proSearch,0,-1);
            $searchValue1 = $searchValue."_";
        }elseif(substr($request->proSearch,-2)=='es' or substr($request->proSearch,-2)=='ES')
        {
            $searchValue = substr($request->proSearch,0,-2);
            $searchValue1 = $searchValue."_";
        }elseif(substr($request->proSearch,-3)=='ies' or substr($request->proSearch,-3)=='IES')
        {
            $searchValue = substr($request->proSearch,0,-3);
            $searchValue1 = $searchValue."_";
        }else
        {
            $searchValue = $request->proSearch;
            $searchValue1 = $searchValue."_";
        }

        $pro = DB::table('category_and_products')
            ->join('product','prod_product_code','=','catpro_prod_code')
            ->join('supplier','supp_code','=','prod_supplier_code')
            ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price','supp_margin','prod_supp_margin','prod_seo_title')
            ->where('prod_product_code','LIKE',"%$searchValue%")
            ->orWhere('product_name','LIKE',"%$searchValue%")
            ->where('supp_flag','=','1')->where('prod_flag','=','1')
            ->groupBy('prod_product_code')
            ->orderBy('supp_seq_no','ASC')->orderBy('prod_product_code','ASC')->orderBy('product_name','ASC')->limit(10)->get();

        $output = '';

        if (count($pro)>0)
        {
            foreach ($pro as $row)
            {
                $url = route('ProductDetail', $row->prod_seo_title);

                $output .= '<a href="'.$url.'"><li>'.$row->product_name.' - '.$row->prod_supplier_code.'</li></a>';
            }
        }
        else {

            $output .= '<li>'.'Product not found'.'</li>';
        }

        return $output;
    }
}
