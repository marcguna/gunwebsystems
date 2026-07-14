<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;
use App\product;
use App\supplier;
use App\duplicateSeoTitle;


class SeoController extends Controller
{
    public function viewFunction ()
    {
       $arr["supplier"] = DB::table('supplier')
                              ->join('product','supp_code','=','prod_supplier_code')
                              ->select('prod_supplier_code','supp_code','supp_name')
                              ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();

       return view('backend.seo_function.seo_function')->with($arr);
    }

    public function seoTopCateTitle(Request $request)
    {
        $arr["supplier"] = DB::table('supplier')
            ->join('product','supp_code','=','prod_supplier_code')
            ->select('prod_supplier_code','supp_code','supp_name')
            ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();

            $topCate = DB::table('top_level_category')
                       ->select('top_level_category.*')->where('tolc_flag','=','1')->get();

            foreach ($topCate as $wt)
            {
                //var_dump($wt->tolc_name);
                if($wt->tolc_seo_title!="")
                {
                    //return view('backend.seo_function.seo_function')->with('message','Just Return');
                }else
                {
                    $topCateName = str_replace(' ','-',$wt->tolc_name);

                    top_level_category::where('tolc_name',$wt->tolc_name)->update([
                        'tolc_seo_title' => $topCateName,
                    ]);

                    //return view('backend.seo_function.seo_function')->with('message','Successfully Updated');
                }
            }

        return redirect('seo_function')->with($arr)->with('message','Successfully Top Level Seo Title Updated');
    }

    public function seoSubOneTitle()
    {
        $arr["supplier"] = DB::table('supplier')
            ->join('product','supp_code','=','prod_supplier_code')
            ->select('prod_supplier_code','supp_code','supp_name')
            ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();

        $subCateOne = DB::table('sub_category_one')
            ->select('sub_category_one.*')->where('suco_flag','=','1')->get();

        foreach ($subCateOne as $wt)
        {
            //var_dump($wt->tolc_name);
            if($wt->suco_seo_title!="")
            {
                //return view('backend.seo_function.seo_function')->with('message','Just Return');
            }else
            {
                $subCateOneName = str_replace(' ','-',$wt->suco_name);

                sub_category_one::where('suco_name',$wt->suco_name)->update([
                    'suco_seo_title' => $subCateOneName,
                ]);

                //return view('backend.seo_function.seo_function')->with('message','Successfully Updated');
            }
        }

        //return view('backend.seo_function.seo_function')->with('message','Successfully Sub Category One Title Updated');
        return redirect('seo_function')->with($arr)->with('message','Successfully Sub Category One Title Updated');
    }

    public function seoSubTwoTitle()
    {
        $arr["supplier"] = DB::table('supplier')
            ->join('product','supp_code','=','prod_supplier_code')
            ->select('prod_supplier_code','supp_code','supp_name')
            ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();

        $subCateTwo = DB::table('sub_category_two')
            ->select('sub_category_two.*')->where('suct_flag','=','1')->get();

        foreach ($subCateTwo as $wt)
        {
            //var_dump($wt->tolc_name);
            if($wt->suct_seo_title!="")
            {
                //return view('backend.seo_function.seo_function')->with('message','Just Return');
            }else
            {
                $subCateTwoName = str_replace(' ','-',$wt->suct_name);

                sub_category_two::where('suct_name',$wt->suct_name)->update([
                    'suct_seo_title' => $subCateTwoName,
                ]);

                //return view('backend.seo_function.seo_function')->with('message','Successfully Updated');
            }
        }

        //return view('backend.seo_function.seo_function')->with('message','Successfully Sub Category Two Title Updated');
        return redirect('seo_function')->with($arr)->with('message','Successfully Sub Category Two Title Updated');
    }
    
    public function formatproductSeoTitle()
    {
        
        DB::select('call GetFormatSEOTitle()');

        //return view('backend.seo_function.seo_function')->with('message','Successfully Sub Category Two Title Updated');
        return redirect('seo_function')->with('message','Successfully Formated Product SEO Title');
    }

    public function productSeoTitle(Request $request)
    {


        $arr["supplier"] = DB::table('supplier')
                        ->join('product', 'supp_code', '=', 'prod_supplier_code')
                        ->select('prod_supplier_code', 'supp_code', 'supp_name')
                        ->where('prod_seo_title', '!=', 'product.id')
                        ->groupBy('prod_supplier_code')
                        ->get();
    
        $returnMessage = "";
        
        // Utility function to format product names
        function formatProductName($productName) {
            $productName = trim($productName);
            $replacePairs = [
                ' ' => '-', '--' => '-', '---' => '-', '&' => 'and', '%' => '', '/' => '-',
                '\'' => '', '"' => '', ',' => '', ';' => '', '<' => '', '>' => '', 
                '(' => '', ')' => '', '$' => '', '#' => '', '.' => '', '@' => '', 
                '+' => '', '?' => '', ':-' => '', '---' => ''
            ];
            return str_replace(array_keys($replacePairs), array_values($replacePairs), $productName);
        }
    
        foreach ($request->supp_range as $SupplierNameList) {
            // Get products for the current supplier
            $products = DB::table('product')
                        ->select('product.*')
                        ->where('prod_supplier_code', '=', $SupplierNameList)
                        ->where('prod_flag', '=', '1')
                        ->get();
    
            foreach ($products as $product) {
                // Format product name into SEO-friendly title
                if (!empty($product->prod_seo_title)) {
                    $formattedProductName = formatProductName($product->product_name);
    
                    // Check for duplicate SEO titles
                    $duplicateProduct = DB::table('product')
                                        ->where('prod_seo_title', '=', $product->prod_product_code)
                                        ->where('prod_supplier_code', '=', $request->supp_range)
                                        ->get();
    
                    $duplicateCount = $duplicateProduct->count();
    
                    try {
                        product::where('product_name', $product->product_name)
                                ->where('prod_supplier_code', '=', $SupplierNameList)
                                ->where('prod_seo_title', '=', $product->prod_product_code)
                                ->update(['prod_seo_title' => $formattedProductName]);
                    } catch (QueryException $e) {
                        if ($e->errorInfo[1] == 1062) {
                            // Handle duplicate SEO title
                            $duplicateTitle = DB::table('duplicate_seo_title')
                                            ->select('duplicate_seo_title.*', DB::raw("MAX(tot_count) as count"))
                                            ->where('seo_title', '=', $formattedProductName)
                                            ->first();
    
                            $totalCount = $duplicateTitle->count ?? 0;
                            $finalCount = $totalCount + 1;
    
                            // Insert or update the duplicate_seo_title record
                            if (empty($totalCount)) {
                                DB::table('duplicate_seo_title')->insert([
                                    'seo_title' => $formattedProductName,
                                    'supp_code' => $product->prod_supplier_code,
                                    'tot_count' => $finalCount,
                                ]);
                            } else {
                                DB::table('duplicate_seo_title')
                                  ->where('seo_title', '=', $formattedProductName)
                                  ->update(['tot_count' => $finalCount]);
                            }
    
                            // Update product with new unique SEO title
                            $uniqueProductName = $formattedProductName . "-" . $finalCount;
                            product::where('prod_supplier_code', '=', $product->prod_supplier_code)
                                   ->where('prod_seo_title', '=', $product->prod_product_code)
                                   ->update(['prod_seo_title' => $uniqueProductName]);
                        } else {
                            throw $e;
                        }
                    }
                } else {
                    try {
                        $formattedProductName = formatProductName($product->product_name);
                        product::where('product_name', $product->product_name)
                                ->update(['prod_seo_title' => $formattedProductName]);
                    } catch (QueryException $e) {
                        if ($e->errorInfo[1] == 1062) {
                            echo 'Must be unique';
                        } else {
                            throw $e;
                        }
                    }
                }
            }
    
            $returnMessage .= "<div> Supplier: " . $SupplierNameList . "</div>";
        }

        return redirect('seo_function')->with($arr)->with('message',$returnMessage.' Successfully Product Seo Title Updated');
    }
}
