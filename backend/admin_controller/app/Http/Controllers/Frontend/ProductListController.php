<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Session\Session;
use Illuminate\Support\Facades\Http;

use Illuminate\Database\Query\Builder;

use App\product;
use App\quantity_break;
use App\category_product;
use App\cart;
use App\supplier;

use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;

use App\long_description;

use App\sysmaster;



class ProductListController extends Controller
{
    public function showProductList()
    {
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();

        $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name','ASC')->get();

        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        $max = DB::table('product')
                ->select(['product.*',DB::raw('MAX(quab_quantity) AS qty')])
                ->LeftJoin('quantity_break', 'quab_product_code', '=', 'prod_product_code')
                ->where('prod_flag','=','1')
                ->groupBy('prod_product_code')
                ->get();

        $pro = array();
        foreach ($max as $wt)
        {
            $maCode = DB::table('product')
                        ->join('quantity_break', 'quab_product_code', '=', 'prod_product_code')
                        ->select('prod_product_code','product_name','prod_image1','quab_price','quab_quantity')
                        ->where('prod_product_code','=',$wt->prod_product_code)
                        ->where('quab_quantity','=',$wt->qty)
                        ->where('prod_flag','=','1')
                        ->get();

            array_push($pro,$maCode);
        }
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return view('product')->with(['pro'=>$pro,'subCate'=>$subCate,'cateInfo'=>$cate,'suppList'=>$suppList]);
    }

    public function showProductwithCate(Request $request, $id,$mId)
    {

        $breadcrumb = DB::table('category_assign')
                      ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                      ->join('top_level_category','top_level_category.id','=','top_cat_id')
                      ->select('tolc_name','top_level_category.id as topCatBreadId','sub_category_one.id as subCateId','suco_name','suco_h1_tag','suco_h2_tag','tolc_seo_title','suco_seo_title','suco_meta_desci','suco_meta_key')
                      ->where('suco_seo_title','=',$mId)->where('tolc_seo_title','=',$id)
                      ->first();
                      
        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        $cate = DB::table('top_level_category')
                ->join('category_assign','top_cat_id','=','top_level_category.id')
                ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
                ->where('tolc_flag','=','1')->where('tolc_position','!=','0')
                ->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
                ->get();

        $subCate = sub_category_one::orderBy('suco_name','ASC')->get();
        
        $pricerange = DB::table('sysmaster')->where('sysm_val_type','=','price_range')->first();

        if($request->viewmode!='' && $request->session()->has('pageView'))
        {
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');

        }elseif($request->viewmode!='' && !$request->session()->has('pageView')){
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');
        }
        elseif($request->viewmode=='' && $request->session()->has('pageView')){
            $pageView = $request->session()->get('pageView');
        }else{
            $pageView = "grid";
        }


        if($request->pagesize!='' && $request->session()->has('perPage'))
        {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');

        }elseif($request->pagesize!='' && !$request->session()->has('perPage')){
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        }
        elseif($request->pagesize=='' && $request->session()->has('perPage')){
            $pagination = $request->session()->get('perPage');
        }else{
            $pagination = 12;
        }
        
        
        
            if(isset($request->orderby))
            {
                $sortArr = explode('-', $request->orderby);
    
                if ($sortArr[1] == "n")
                {
                    if ($sortArr[0] != '' && $request->session()->has('sortName')) 
                    {
                        $request->session()->forget('sortPrice');
                        $request->session()->put('sortName', $sortArr[0]);
                        $sortName = $request->session()->get('sortName');
                    } elseif ($sortArr[0] != '' && !$request->session()->has('sortName')) 
                    {
                        $request->session()->forget('sortPrice');
                        $request->session()->put('sortName', $sortArr[0]);
                        $sortName = $request->session()->get('sortName');
                    } elseif ($sortArr[0] == '' && $request->session()->has('sortName')) 
                    {
                        $request->session()->forget('sortPrice');
                        $sortName = $request->session()->get('sortName');
                    } else {
                        $sortName = "ASC";
                    }
                }
    
                if ($sortArr[1] == "p") {
                    if ($sortArr[0] != '' && $request->session()->has('sortPrice')) 
                    {
                        $request->session()->forget('sortName');
                        $request->session()->put('sortPrice', $sortArr[0]);
                        $sortPrice = $request->session()->get('sortPrice');
                    } elseif ($sortArr[0] != '' && !$request->session()->has('sortPrice')) 
                    {
                        $request->session()->forget('sortName');
                        $request->session()->put('sortPrice', $sortArr[0]);
                        $sortPrice = $request->session()->get('sortPrice');
                    } elseif ($sortArr[0] == '' && $request->session()->has('sortPrice')) 
                    {
                        $request->session()->forget('sortName');
                        $sortPrice = $request->session()->get('sortPrice');
                    } else {
                        $sortPrice = "ASC";
                    }
                }
            }else{
                $sortName = "ASC";
                $sortPrice = "ASC";
            }

        

        if($request->session()->get('sortName')!="")
        {
            // echo "1";
            // exit;
            
            $pro = DB::table('category_and_products')
                ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
                ->join('product','prod_product_code','=','catpro_prod_code')
                ->join('supplier','supp_code','=','prod_supplier_code')
                ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price','supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path')
                ->where('prod_flag','=','1')->where('suco_seo_title','=',$mId);
                if(empty($request->range_1_min) || $request->range_1_min=="0" AND $request->range_1_max!="")
                {
                    
                    $priceMinRange = "0.01";
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$priceMinRange, $request->range_1_max]);
                                
                }elseif((empty($request->range_1_min) || $request->range_1_min=="0") AND ($request->range_1_max=="" || $request->range_1_max=="0"))
                {
                    $priceMinRange = "0.01";
                    $priceMaxRange = $pricerange->sysm_value;
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$priceMinRange, $priceMaxRange]);
                }
                else{
                    
                    $priceMinRange = $request->range_1_min;
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max]);
                }
                $pro = $pro->where('supp_flag','=','1')
                ->groupBy('prod_product_code')
                ->orderBy('supp_seq_no','ASC')->orderBy('product_name',$request->session()->get('sortName'))->orderBy('prod_sorting','ASC')->paginate($pagination);
                
                if($request->range_1_max!="")
                {
                    $pro->appends(['orderby'=>$request->orderby,'range_1_min'=>$priceMinRange,'range_1_max'=>$request->range_1_max]);
                }else{
                    $pro->appends(['orderby'=>$request->orderby,'range_1_min'=>$priceMinRange,'range_1_max'=>$priceMaxRange]);
                }
                
        }elseif ($request->session()->get('sortPrice')!="")
        {
            // echo "2";
            // exit;
            
            $pro = DB::table('category_and_products')
                ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
                ->join('product','prod_product_code','=','catpro_prod_code')
                ->join('supplier','supp_code','=','prod_supplier_code')
                ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price','supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path')
                ->where('prod_flag','=','1')->where('suco_seo_title','=',$mId);
                if(empty($request->range_1_min) || $request->range_1_min=="0" AND $request->range_1_max!="")
                {
                    
                    $priceMinRange = "0.01";
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$priceMinRange, $request->range_1_max]);
                                
                }elseif((empty($request->range_1_min) || $request->range_1_min=="0") AND ($request->range_1_max=="" || $request->range_1_max=="0"))
                {
                    $priceMinRange = "0.01";
                    $priceMaxRange = $pricerange->sysm_value;
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$priceMinRange, $priceMaxRange]);
                }
                else{
                    
                    $priceMinRange = $request->range_1_min;
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max]);
                }
                $pro = $pro->where('supp_flag','=','1')
                ->groupBy('prod_product_code')
                ->orderBy(DB::raw('product.prod_from_price * supplier.supp_margin'),$request->session()->get('sortPrice'),$sortPrice)->orderBy('prod_sorting','ASC')->paginate($pagination);
                
                
                if($request->range_1_max!="")
                {
                    $pro->appends(['orderby'=>$request->orderby,'range_1_min'=>$priceMinRange,'range_1_max'=>$request->range_1_max]);
                }else{
                    $pro->appends(['orderby'=>$request->orderby,'range_1_min'=>$priceMinRange,'range_1_max'=>$priceMaxRange]);
                }
        }else{
            
            // echo "3";
            // exit;
            
            //dd($request->range_1_min);
            
            $pro = DB::table('category_and_products')
                ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
                ->join('product','prod_product_code','=','catpro_prod_code')
                ->join('supplier','supp_code','=','prod_supplier_code')
                ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price','supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path')
                ->where('prod_flag','=','1')->where('suco_seo_title','=',$mId);
                if(empty($request->range_1_min) || $request->range_1_min=="0" AND $request->range_1_max!="")
                {
                    
                    $priceMinRange = "0.01";
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$priceMinRange, $request->range_1_max]);
                                
                }elseif((empty($request->range_1_min) || $request->range_1_min=="0") AND ($request->range_1_max=="" || $request->range_1_max=="0"))
                {
                    $priceMinRange = "0.01";
                    $priceMaxRange = $pricerange->sysm_value;
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$priceMinRange, $priceMaxRange]);
                }
                else{
                    
                    $priceMinRange = $request->range_1_min;
                    $pro =  $pro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max]);
                }
                $pro = $pro->where('supp_flag','=','1')
                ->groupBy('prod_product_code')
                ->orderBy('supp_seq_no','ASC')->orderBy('prod_sorting','ASC')->orderBy('product_name','ASC')->paginate($pagination);
                
                if($request->range_1_max!="")
                {
                    $pro->appends(['orderby'=>$request->orderby,'range_1_min'=>$priceMinRange,'range_1_max'=>$request->range_1_max]);
                }else{
                    $pro->appends(['orderby'=>$request->orderby,'range_1_min'=>$priceMinRange,'range_1_max'=>$priceMaxRange]);
                }
        }

        $sysfromPrice = sysmaster::where('sysm_def_id','from_price')->first();
        
        $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        //dd($pagination);
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return view('product')->with([
            'subCateList'=>$subCateList,'pro'=>$pro,'subCate'=>$subCate,'cateInfo'=>$cate,'breadcrumb'=>$breadcrumb,'sysfromPrice'=>$sysfromPrice,'pagination'=>$pagination,'suppList'=>$suppList
        ]);
    }


    public function showProductDetail($id,$calcFun="")
    {
        $breadcrumb = DB::table('category_and_products')
                        ->join('product','prod_product_code','=','catpro_prod_code')
                        ->join('category_assign','sub_cat_one_id','=','catpro_sub_cat_one')
                        ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                        ->select('suco_name')
                        ->where('prod_flag','=','1')->where('prod_seo_title','=',$id)
                        ->first();

        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title','tolc_buy_now')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();

        $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();

        $product = DB::table('product')
                   ->join('supplier','supp_code','=','prod_supplier_code')
                   ->select('product.*','supplier.supp_margin','supplier.supp_buy_now','supplier.supp_name','supplier.supp_decoration_type','supp_product_image_path')
                   ->where('prod_flag','=','1')->where('prod_seo_title','=',$id)
                   ->first();
                   
        $sysSuppMargin = sysmaster::where('sysm_def_id','supplier_margin')->first();
        $sysProdMargin = sysmaster::where('sysm_def_id','product_margin')->first();

        if(!empty($qtyMargin))
        {
            $qtyDetail =  DB::table('quantity_break')
                          ->join('supplier_margin','suppm_code','=','quab_supplier_code')
                          ->select('quantity_break.*','supplier_margin.*')
                          ->where('quab_quantity_break_level','=',DB::raw("`suppm_break_level`"))
                          ->where('quab_product_code',$product->prod_product_code)
                          ->where('quab_quantity','!=','0')->get();
        }else
            {
                $qtyDetail =  DB::table('quantity_break')
                    ->select('quantity_break.*')
                    ->where('quab_product_code',$product->prod_product_code)
                    ->where('quab_quantity','!=','0')->get();
            }

        $qtyBreak = DB::table('quantity_break')
                    ->select([DB::raw('MAX(quab_quantity) AS qty')])
                    ->where('quab_product_code','=',$product->prod_product_code)
                    ->where('quab_quantity','!=','0')
                    ->first();

        $qtyBreakPrice = DB::table('quantity_break')
                            ->select('quab_price')
                            ->where('quab_product_code','=',$product->prod_product_code)
                            ->where('quab_quantity','!=','0')
                            ->where('quab_quantity','=',$qtyBreak->qty)
                            ->first();

        $minQty = DB::table('quantity_break')
                  ->select([DB::raw('MIN(quab_quantity) AS qty')])
                  ->where('quab_product_code','=',$product->prod_product_code)
                  ->where('quab_quantity','!=','0')
                  ->first();

        $alternativeViewList = Http::withHeaders([
                                        'accept' => 'application/json'
                                      ])->get('http://dataprocess.gwspromoweb.com.au/SearchableDB/restAPI/newAlternativeImageRead.php?pro_code='.$product->prod_product_code)->json();
        
        $newAlternativeImageStoreString="";
        if($alternativeViewList["Result"][0]["final"] == "productFound") {
            $newAlternativeImageStoreString = json_encode($alternativeViewList["Result"][0]["imges"]);
        }
        
        $prodNewStockCount = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/stock/newIndex.php', [
            'supplier' => $product->prod_supplier_code,
            'request_type' => 'permission_1',
        ])->json();
        
        $prodStockCount = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/stock/index.php', [
            'supplier' => $product->prod_supplier_code,
            'product_code' => $product->prod_product_code,
        ])->json();
        
       //dd($prodStockCount);
        
        /* requesting grand suppliers for multi specsheet */
        
       $multiSuppList = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/specsheet/index.php', [
            'request_type' => 'supplierlistformultiple',
            'supplier' => $product->prod_supplier_code,
            'product_code' => $product->prod_product_code,
        ])->json();
        
        
        
        /* requesting grand supplier for single specsheet */
        
        $singleSuppList = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/specsheet/index.php', [
            'request_type' => 'supplierlist',
            'supplier' => $product->prod_supplier_code,
            'product_code' => $product->prod_product_code,
        ])->json();
        
        //dd($singleSuppList);
        
        $prodSpecSheet = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/specsheet/index.php', [
            'request_type' => 'specsheet',
            'supplier' => $product->prod_supplier_code,
            'product_code' => $product->prod_product_code,
        ])->json();
        
        $prodCrossPrice = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/pricecheck/index.php', [
            'request_type' => 'priceCheck',
            'supplier' => $product->prod_supplier_code,
            'product_code' => $product->prod_product_code,
        ])->json();
        
        $CatWalk = Http::post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/catWalkVideo/index.php', [
            'request_type' => 'specsheet',
            'supplier' => $product->prod_supplier_code,
            'product_code' => $product->prod_product_code,
        ])->json();

        $sysfromPrice = sysmaster::where('sysm_def_id','from_price')->first();
        $sysQtyPrice  = sysmaster::where('sysm_def_id','quantity_price')->first();
        $sysLogo      = sysmaster::where('sysm_def_id','add_logo')->first();
        $sysMasterStockCount = sysmaster::where('sysm_def_id','=','stock_count')->first();
        $sysMasterCrossPrice = sysmaster::where('sysm_def_id','=','cross_price')->first();
        $referencecode = sysmaster::where('sysm_def_id','reference_code_show')->first();
        $productcode = sysmaster::where('sysm_def_id','product_code_show')->first();

        $descrip = DB::table('product')->select('prod_long_description','prod_supplier_code', 'prod_decoration_type')->where('prod_seo_title','=',$id)->first();

        $longDesc = $this->long_desc_adding_function($descrip->prod_long_description,$descrip->prod_supplier_code);

        $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        $qtyResult="";
        $productResult="";
        $suppResult="";
        $pId="";
        $dId ="";
        $sysMasterResult="";
        $decorationlist="";
        $supplierlist="";
        $sysMasterResultDecMUp="";
        $sysMasterResultLogoSUp="";
        $sysMasterResultTaxRate="";
        
        $qtyResult = DB::table('quantity_break')->select('quantity_break.*')->where('quab_product_code', '=', $product->prod_product_code)->get();
        $productResult = DB::table('product')->select('product_name', 'prod_long_description', 'prod_supplier_code','prod_decoration_type')->where('prod_product_code', '=', $product->prod_product_code)->first();
        
        // select all decorations 
        $decorationlist = DB::table('decoration')->select('deco_print_type', 'deco_name')->where('deco_flag', '!=', 0)
                          ->where('deco_is_main_type', '=', 1)->orderBy('deco_print_type', 'DESC')->take(100)->get();
        
        $supplierlist = DB::table('supplier')->select('supp_code', 'supp_name', 'supp_margin')->where('supp_flag', '!=', 0)->orderBy('supp_name', 'ASC')->take(100)->get();

        // foreach ($productResult as $pR)
        // {
           $suppResult = DB::table('supplier')->select('supp_margin')->where('supp_code','=',$productResult->prod_supplier_code)->get(); 
        // }
        
        $productCodeOnly = explode("_", $product->prod_product_code);
        
        $supp_dec_type = DB::table('supplier')->select('supp_decoration_type')->where('supp_code','=',$product->prod_supplier_code)->first();
        
        /******** only for caculator and normal dec start **************/
        $local_dec_list_all = array();$array_index=0;
        $myArray = explode(',', $product->prod_decoration_type);
        $local_dec_list = DB::table('decoration')->select('deco_print_type','deco_name','deco_main_type', 'deco_logo_setup_charge')->where('deco_is_main_type', '0')->get();
        
        foreach($local_dec_list as $value){
            $local_dec_list_all[$array_index]["main_decoration"] = $value->deco_main_type;
            $local_dec_list_all[$array_index]["decoration_code"] = $value->deco_print_type;
            $local_dec_list_all[$array_index]["decoration_name"] = $value->deco_name;
            $local_dec_list_all[$array_index]["setup_change"] = $value->deco_logo_setup_charge;
            
            $array_index_sub=1;
            $local_dec_price_list = DB::table('decoration_price')->select('decp_quantity', 'decp_price')->where('decp_print_type', $value->deco_print_type)->get();
            foreach($local_dec_price_list as $value_1){
                $local_dec_list_all[$array_index]["q".$array_index_sub] = $value_1->decp_quantity;
                $local_dec_list_all[$array_index]["p".$array_index_sub] = $value_1->decp_price;
                $array_index_sub++;
            }
            $array_index++;
        }
        $DecorationAPI_for_cus_calc["data"] = $local_dec_list_all;
        /******** only for caculator and normal dec end **************/
        
        $decArr = explode(',',$product->prod_decoration_type);
        if($supp_dec_type->supp_decoration_type == "api")
        {
            $DecorationAPI = Http::withHeaders([
                                'accept' => 'application/json'
                            ])->post('http://dataprocess.gwspromoweb.com.au/dataSystem/mpsclientapi/decoration/index.php', [
                                'accessKey' => '68/3tCL45wWA.=mFDKZQB:fgD9:z?:vE73',
                                'data' => [
                                    'supplier' => $productResult->prod_supplier_code,
                                    'product_code' => $productCodeOnly[0],
                                ]
                            ])
                        ->json();
            if($DecorationAPI["data"]=="No Data Found")$DecorationAPI["data"]=array();
            
        } else {
            
            $local_dec_list_all = array();$array_index=0;
            $myArray = explode(',', $product->prod_decoration_type);
            $local_dec_list = DB::table('decoration')->select('deco_print_type','deco_name','deco_main_type', 'deco_logo_setup_charge')->whereIn('deco_main_type', $myArray)->get();
            
            foreach($local_dec_list as $value){
                $local_dec_list_all[$array_index]["main_decoration"] = $value->deco_main_type;
                $local_dec_list_all[$array_index]["decoration_code"] = $value->deco_print_type;
                $local_dec_list_all[$array_index]["decoration_name"] = $value->deco_name;
                $local_dec_list_all[$array_index]["setup_change"] = $value->deco_logo_setup_charge;
                
                $array_index_sub=1;
                $local_dec_price_list = DB::table('decoration_price')->select('decp_quantity', 'decp_price')->where('decp_print_type', $value->deco_print_type)->get();
                foreach($local_dec_price_list as $value_1){
                    $local_dec_list_all[$array_index]["q".$array_index_sub] = $value_1->decp_quantity;
                    $local_dec_list_all[$array_index]["p".$array_index_sub] = $value_1->decp_price;
                    $array_index_sub++;
                }
                $array_index++;
            }
            $DecorationAPI["data"] = $local_dec_list_all;
            
        }
        
        $pId = $product->prod_product_code;
        $dId = $product->prod_decoration_type;
        
        $sysMasterResult = DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','freight')->where('sysm_def_id','=','freight_markup')->get();

        $sysMasterResultDecMUp =DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','decoration')->where('sysm_def_id','=','decoration_markup')->get();

        $sysMasterResultLogoSUp =DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','logo_setup')->where('sysm_def_id','=','logo_setup_margin')->get();

        $sysMasterResultTaxRate =DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','tax')->where('sysm_def_id','=','tax_rate')->get();
        
        $sysMasterResultFreight =DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','freight')->where('sysm_def_id','=','freight_markup')->get();
        
        $sysMasterResultFreightPer =DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','freight_percentage')->where('sysm_def_id','=','freight_percentage')->get();
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return view('product-detail')->with(['product'=>$product,
                                                    'qtyBreak'=>$qtyBreak,
                                                    'MinQty'=>$minQty,
                                                    'subCate'=>$subCate,
                                                    'cateInfo'=>$cate,
                                                    'breadcrumb'=>$breadcrumb,
                                                    'quabPrice'=>$qtyBreakPrice,
                                                    'qtyDetail'=>$qtyDetail,
                                                    'sysfromPrice'=>$sysfromPrice,
                                                    'sysQtyPrice'=>$sysQtyPrice,
                                                    'newAlternativeImageStoreString' => $newAlternativeImageStoreString,
                                                    'longDescription'=> $longDesc,
                                                    'suppList'=>$suppList,
                                                    'subCateList'=>$subCateList,
                                                    'sysLogo'=>$sysLogo,
                                                    'qtyResult'=>$qtyResult,
                                                    'productResult'=>$productResult,
                                                    'suppResult'=>$suppResult,
                                                    'pId'=>$pId,
                                                    'dId'=>$dId,
                                                    'sysMasterResult'=>$sysMasterResult,
                                                    'decorationlist'=>$DecorationAPI["data"],
                                                    'decorationlistString'=>json_encode($DecorationAPI["data"]),
                                                    'decorationlist_cus_calc'=>$DecorationAPI_for_cus_calc["data"],
                                                    'decorationlistString_cus_calc'=>json_encode($DecorationAPI_for_cus_calc["data"]),
                                                    'selectedSupplierCode'=>$decorationlist,
                                                    'supplierlist'=>$supplierlist,
                                                    'sysMasterResultDecMUp'=>$sysMasterResultDecMUp,
                                                    'sysMasterResultLogoSUp'=>$sysMasterResultLogoSUp,
                                                    'sysMasterResultTaxRate'=>$sysMasterResultTaxRate,
                                                    'sysMasterResultFreight'=>$sysMasterResultFreight,
                                                    'sysMasterResultFreightPer'=>$sysMasterResultFreightPer,
                                                    'calcFun'=>$calcFun,
                                                    'manualDeco' => $DecorationAPI,
                                                    'prodStockCount' => $prodStockCount,
                                                    'sysMasterStockCount' => $sysMasterStockCount,
                                                    'sysMasterCrossPrice' => $sysMasterCrossPrice,
                                                    'prodSpecSheet' => $prodSpecSheet,
                                                    'prodCrossPrice' => $prodCrossPrice,
                                                    //'topcate'=>$topcate,
                                                    'referencecodeflag' => $referencecode,
                                                    'pro_code_show' => $productcode,
                                                    'sysSuppMargin' => $sysSuppMargin,
                                                    'sysProdMargin' => $sysProdMargin,
                                                    'CatWalk' => $CatWalk,
                                                ]);

    }
    
    function decMarginForQtyLevel(Request $request){ // this is coming from DB. we don't have separate upload for this. I manually added some values from that it's returning. 
        $decMarginForQtyLevel= DB::table('margin')->select('marg_margin')->where('marg_supplier_code', '=', $request->supplier)->where('marg_quantity_break_level', '=', $request->qtyLevel)->first();
        return response()->json(['decMarginForQtyLevel'=>$decMarginForQtyLevel->marg_margin]);
    }
    
    // public function show(Request $request, $id,$dId)
    // {
        
    //     dd($id);
        
    //     $arr['qtyResult'] = DB::table('quantity_break')->select('quantity_break.*')->where('quab_product_code', '=', $id)->get();
    //     $arr['productResult'] = DB::table('product')->select('product_name', 'prod_long_description', 'prod_supplier_code','prod_decoration_type')->where('prod_product_code', '=', $id)->get();
    //     // select all decorations 
    //     $arr['decorationlist'] = DB::table('decoration')->select('deco_print_type', 'deco_name')->where('deco_flag', '!=', 0)->where('deco_is_main_type', '=', 1)->orderBy('deco_print_type', 'DESC')->take(100)->get();
    //     $arr['supplierlist'] = DB::table('supplier')->select('supp_code', 'supp_name', 'supp_margin')->where('supp_flag', '!=', 0)->orderBy('supp_name', 'ASC')->take(100)->get();

    //     foreach ($arr['productResult'] as $pR)
    //     {
    //       $arr['suppResult']=DB::table('supplier')->select('supp_margin')->where('supp_code','=',$pR->prod_supplier_code)->get(); 
    //     }
        
    //     $arr["pId"] = $id;
    //     $arr["dId"] = $dId;
    //     $arr['sysMasterResult']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','freight')->where('sysm_def_id','=','freight_markup')->get();

    //     $arr['sysMasterResultDecMUp']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','decoration')->where('sysm_def_id','=','decoration_markup')->get();

    //     $arr['sysMasterResultLogoSUp']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','logo_setup')->where('sysm_def_id','=','logo_setup_margin')->get();
    //     //$this->showDefualtDecoration($id);
    //     $arr['sysMasterResultTaxRate']=DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','tax')->where('sysm_def_id','=','tax_rate')->get();
        
    //     return view('calculater')->with($arr);
    // }

    public function decListShow(Request $request)
    {
        // return response()->json(['success'=>$productResult2]);
        //$arr['productResult'] = DB::table('decoration')->select('deco_print_type', 'deco_name', 'deco_logo_setup_charge')->where('deco_print_type', '=', $request->dId)->where('deco_prod_code', '=', $request->proId)->get();
        
        $getDecorationType = DB::table('supplier')->select('supp_decoration_type')->where('supp_code', '=', $request->supplierCode)->first();

        $productResult = DB::table('decoration')->select('deco_print_type', 'deco_name', 'deco_logo_setup_charge')
                                                        ->where('deco_main_type', '=', $request->dId)
                                                        ->where('deco_is_main_type', '=', 0)
                                                        ->first();
        $htmlRow="";
        $decRow =0;
        $decTotal=0;
        $setUpTotal=0;
        if (!empty($productResult->deco_print_type) && $getDecorationType->supp_decoration_type == "Normal") {
            $productResult2 = DB::table('decoration_price')->select('decp_price')->where('decp_print_type', '=', $productResult->deco_print_type)->where('decp_quantity', '=', $request->qty)->first();
            
            $htmlRow .=" <tr id=\"editRowId_$decRow\">
                                <th scope=\"row\"><input type=\"hidden\" name=\"decoName[]\" id=\"decoName[]\" value=\"$productResult->deco_name\" />  $productResult->deco_name</th>
                                <td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_$decRow\" value=\"{$productResult2->decp_price}\" disabled> <input type=\"hidden\" id=\"unitCostHidden_$decRow\" value=\"{$productResult2->decp_price}\"> </td>
                                <td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_$decRow\" value=\"{$productResult->deco_logo_setup_charge}\" disabled> <input type=\"hidden\" id=\"setUpChargeHidden_$decRow\" value=\"{$productResult->deco_logo_setup_charge}\" > </td>
                                <td id=\"editColId_$decRow\"><button id=\"edit_$decRow\" onclick=\"editDec($decRow)\">Edit</button></td>
                                <td><button onclick=\"deleteRow($decRow)\">Delete</button></td>
                            </tr>";
            $decTotal = $decTotal+ $productResult2->decp_price;
            $setUpTotal = $setUpTotal + $productResult->deco_logo_setup_charge;
        } else { // default
            $htmlRow .=" <tr id=\"editRowId_$decRow\">
                            <th scope=\"row\"><input type=\"hidden\" name=\"decoName[]\" id=\"decoName[]\" value=\"Undecorated\" /> Undecorated</th>
                            <td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_$decRow\" value=\"0.00\" disabled> <input type=\"hidden\" id=\"unitCostHidden_$decRow\" value=\"0.00\"> </td>
                            <td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_$decRow\" value=\"00\" disabled> <input type=\"hidden\" id=\"setUpChargeHidden_$decRow\" value=\"0.00\" > </td>
                            <td id=\"editColId_$decRow\"><button id=\"edit_$decRow\" onclick=\"editDec($decRow)\">Edit</button></td>
                            <td><button onclick=\"deleteRow($decRow)\">Delete</button></td>
                        </tr>";
        }
        
        $decRow++;
        $htmlRow .=" <input type='hidden' id='decTableRowCounter' value='{$decRow}'>";
        // $htmlRow .=" <input type='hidden' id='decTotalHidden' value='{$decTotal}'> <input type='hidden' id='setUpTotalHidden' value='{$setUpTotal}'> <input type='hidden' id='decTableRowCounter' value='{$decRow}'>";
        // $htmlRow .=" <tr><td><input type='hidden1' id='decTotalHidden' value='{$decTotal}'> <input type='hidden1' id='setUpTotalHidden' value='{$setUpTotal}'> <input type='hidden1' id='decTableRowCounter' value='{$decRow}'></tr></td>";
//        echo $request->proId;
        //echo "100";
        return response()->json(['success'=>$htmlRow]);
    }

    public function decListShowByDecKey(Request $request) {
        $arr['productResult'] = DB::table('decoration')->select('deco_print_type', 'deco_name', 'deco_logo_setup_charge')->where('deco_print_type', '=', $request->decKey)->get();
        $htmlRow="";
        $decRow =$request->decTableRowCounter;
        $decTotal=0;
        $setUpTotal=0;
        foreach ($arr['productResult'] as $pR)
        {
            $arr2['productResult2'] = DB::table('decoration_price')->select('decp_price')->where('decp_print_type', '=', $request->decKey)->first();
            //dd($arr2);
            $htmlRow .=" <tr id=\"editRowId_$decRow\">
                                <th scope=\"row\">$pR->deco_name</th>
                                <td><input type=\"text\" name=\"unitCost[]\" id=\"unitCost_$decRow\" value=\"{$arr2['productResult2']->decp_price}\" disabled> <input type=\"hidden\" id=\"unitCostHidden_$decRow\" value=\"{$arr2['productResult2']->decp_price}\" > </td>
                                <td><input type=\"text\" name=\"setUpCharge[]\" id=\"setUpCharge_$decRow\" value=\"{$pR->deco_logo_setup_charge}\" disabled> <input type=\"hidden\"  id=\"setUpChargeHidden_$decRow\" value=\"{$pR->deco_logo_setup_charge}\" > </td>
                                <td id=\"editColId_$decRow\"><button id=\"edit_$decRow\" onclick=\"editDec($decRow)\">Edit</button></td>
                                <td><button onclick=\"deleteRow($decRow)\">Delete</button></td>
                            </tr>";
            $decRow++;
            $decTotal = $decTotal+ $arr2['productResult2']->decp_price;
            $setUpTotal = $setUpTotal + $pR->deco_logo_setup_charge;

        }
        $htmlRow .=" <input type='hidden' id='decTotalHidden' value='{$decTotal}'> <input type='hidden' id='setUpTotalHidden' value='{$setUpTotal}'>";
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return response()->json(['success'=>$htmlRow, 'unitDecPrice'=>$decTotal, 'unitDecSetupCharge'=>$setUpTotal]);
    }

    public function long_desc_adding_function ($longDesc,$supplier)
    {

        $Query = long_description::where('supplier',$supplier)->get();

	    $mainLongDesc=$longDesc;
	    $lineBreakView="";

            foreach($Query as $value)
            {
                if (strpos($mainLongDesc, $value->delimiter, 0) !== false) {
                    $string = $mainLongDesc;
                    $last_space = strpos($string, $value->delimiter, 0);
                    $last_word = substr($string, $last_space);
                    $first_chunk = substr($string, 0, $last_space);

                    $last_word = preg_replace('/'.$value->delimiter.'/','<span style="font-size:'.$value->fontSize.'!important;color:'.$value->fontColor.'!important;font-weight:'.$value->fontWeigh.';" ><strong>'.$value->delimiter.'</strong></span>',$last_word, 1);

                    for ($i=0;$i<$value->lineBreak;$i++)
                    {
                        $lineBreakView .= "<br>";
                    }

                    $mainLongDesc = $first_chunk.$lineBreakView.$last_word;
                }
                else
                    continue;


            $lineBreakView = "";
            }

        // Disconnect to close idle connection early
        DB::disconnect();

            return $mainLongDesc;
	}
    
    public function getThePrice(Request $request)
    {
        // echo $request->input('prodCode');
        // echo $request->input('insertQty');
        
        $insertQty = $request->input('insertQty');
        $selectedDec = json_decode($request->input('selectedDec'), true);
        
        $prod = DB::table('product')
                   ->join('supplier','supp_code','=','prod_supplier_code')
                   ->select('supplier.supp_margin','supplier.supp_name')
                   ->where('prod_flag','=','1')->where('prod_product_code','=',$request->input('prodCode'))
                   ->first();
        
        $html='';
        
        $getDataResult = DB::table('quantity_break')->select('quantity_break.*')
                         ->where('quab_product_code', '=', $request->input('prodCode'))
                         ->where('quab_quantity','<>','0')
                         ->Where('quab_quantity','<=',$request->input('insertQty'))->orderBy('quab_quantity_break_level','DESC')->first();
        
        // decoration calculation start
        $marginTotal=0;
        if(sizeof($selectedDec)>0){
            $DecoMarkup = DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','decoration')->where('sysm_def_id','=','decoration_markup')->first();
            $decKey = array_search($getDataResult->quab_quantity, $selectedDec[0]);
            $decKey_onlyNum = preg_replace('/[^0-9.]+/', '', $decKey);
            foreach($selectedDec as $key=>$value){
                $marginTotal += $value['p'.$decKey_onlyNum] * $DecoMarkup->sysm_value;
            }
        }
        // decoration calculation end
                         
                         if(!empty($prod->suppm_margin))
                         {
                             if($prod->suppm_margin!='')
                                 {
                                     $totPrice = ($prod->suppm_margin * $getDataResult->quab_price) + $marginTotal;
                                     $finalTot = number_format($totPrice,2);
                                 }elseif($prod->supp_margin!='' AND $prod->supp_margin!='0.00')
                                 {
                                     $totPrice = ($prod->supp_margin * $getDataResult->quab_price) + $marginTotal;
                                     $finalTot = number_format($totPrice,2);
                                 }else
                                     {
                                         $totPrice = (1 * $getDataResult->quab_price) + $marginTotal;
                                         $finalTot = number_format($totPrice,2);
                                     }
                         }else{
                             if($prod->supp_margin!='' AND $prod->supp_margin!='0.00')
                                 {
                                     $totPrice = ($prod->supp_margin * $getDataResult->quab_price) + $marginTotal;
                                     $finalTot = number_format($totPrice,2);
                                 }else
                                     {
                                         $totPrice = (1 * $getDataResult->quab_price) + $marginTotal;
                                         $finalTot = number_format($totPrice,2);
                                     }
                         }
                            
        
        $html .='<table border="0" cellspacing="1" cellpadding="0" class="table" id="customers" style="font-size: 14px !important;">
                 <thead><tr><th>Quantity</th><th>'.$request->input('insertQty').'</th></tr></thead>
                 <tbody>
                 <tr><td align="center">Price</td><td align="center">'.$finalTot.'</td>
                 </tr>
                 <tr>
                 <td align="center">Select</td><td align="center"><input type="checkbox" name="customeQty[]" value="'.$insertQty.'-'.$finalTot.'"></td>
                 </tr></tbody>
                 </table>';
                 
        // Disconnect to close idle connection early
        DB::disconnect();
                         
       return response()->json(['html' => $html]);
        
    }
    
    public function EnquiryBasket(Request $request, cart $cart)
    {
        // dd($request->cus_calc_qty);
        if(!$request->session()->has('custom_session_key_11'))
        {
            $request->session()->put('custom_session_key_11', str_random(100));
        }

        $sessionId =  $request->session()->get('custom_session_key_11');

        if($request->quantity!="")
        {
            
            foreach ($request->quantity as $breakQty=>$v)
            {
    
                $break = explode('-',$v);
                
                if(!empty($request->decoName[$breakQty]))
                {
                    $decoration = $request->decoName[$breakQty];
                }else{
                    $decoration = "";
                }
    
                $data1=array
                (
                    'cart_session_id' => $sessionId,
                    'cart_product_code' =>$request->proCode,
                    'cart_decoration' =>$decoration,
                    'cart_product_qty' =>$break[0],
                    'cart_product_price' =>$break[1],
                    'cart_buy_now' =>'1',
                );
                cart::insert($data1);
            }
        
        }
        
        if($request->customeQty!="")
        {
            
            foreach ($request->customeQty as $breakQty=>$cs)
            {
                $break = explode('-',$cs);
                
                if(!empty($request->decoName[$breakQty]))
                {
                    $decoration = $request->decoName[$breakQty];
                }else{
                    $decoration = "";
                }
                
                    $data1=array
                    (
                      'cart_session_id' => $sessionId,
                      'cart_product_code' =>$request->proCode,
                      'cart_decoration' =>$decoration,
                      'cart_product_qty' =>$break[0],
                      'cart_product_price' =>$break[1],
                      'cart_buy_now' =>'1',
                    );
                    
                    cart::insert($data1);
            }
        }
        
        if($request->cus_calc_qty!=""){
            $decNames = implode(", ", $request->decoName);
            $data1=array
                (
                    'cart_session_id' => $sessionId,
                    'cart_product_code' =>$request->proCode,
                    'cart_decoration' =>$decNames,
                    'cart_product_qty' =>$request->cus_calc_qty,
                    'cart_product_price' =>$request->exSellPriceTxt,
                    'cart_buy_now' =>'1',
                );
            cart::insert($data1);
        }
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return redirect()->route('ProductDetail',$request->proSeo)->with('message','Product added to Enquiry Basket');
    }
    
    public function getDecoManualPrice (Request $request)
    {
            $setupCharge=0;
            $decoFinPrice=0;
            $finalPrice=0;
            
            $decorationPriceTotal = array();
            $decCounter=0;
            
            //$decValue01 = str_replace('[','(',$request->decoList);
            //$decValue02 = "'" . implode ( "', '", $request->decoList ) . "'";
            
            print_r($request->decoList);
            exit;
            
            $DecoMarkup = DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','decoration')->where('sysm_def_id','=','decoration_markup')->first();
            
            $decorationCode = DB::select('select `deco_print_type`, `deco_logo_setup_charge` from `decoration` where `deco_print_type` in '. $decValue02);
        
        
            foreach($decorationCode as $value)
            {
                $decoBreakLevel = DB::table('decoration_price')->select('decoration_price.*')->where('decp_print_type',$value->deco_print_type)
                                  ->where('decp_quantity','!=','0')->orderBy('decp_qty_break_leve','ASC')->get();
                
                
                
                foreach($decoBreakLevel as $i => $decpValue)
                {
                    
                    $setupCharge = ($value->deco_logo_setup_charge / $decpValue->decp_quantity);
                    // $decoFinPrice = ($decpValue->decp_price * $DecoMarkup->sysm_value) + $setupCharge;
                    
                    if($decCounter==0)
                    {
                        $decorationPriceTotal[$decpValue->decp_quantity] = (($decpValue->decp_price * $DecoMarkup->sysm_value) + $setupCharge);
                    }else
                    {
                        $decorationPriceTotal[$decpValue->decp_quantity] = (($decpValue->decp_price * $DecoMarkup->sysm_value) + $setupCharge) + $decorationPriceTotal[$decpValue->decp_quantity];
                    }
                    
                    $decCounter++;
                }  
                
                dd($decorationPriceTotal);
                 
            }
            
            $prod = DB::table('product')
                   ->join('supplier','supp_code','=','prod_supplier_code')
                   ->select('supplier.supp_margin','supplier.supp_name')
                   ->where('prod_product_code','=',$request->main_product_code)
                   ->first();
                   
            $qtyDetail_main =  DB::table('quantity_break')
                                ->select('quantity_break.*')
                                ->where('quab_product_code', $request->main_product_code)
                                ->where('quab_quantity','!=','0')->orderBy('quab_quantity_break_level','ASC')->get();
                                
            foreach($qtyDetail_main as $key => $quaValue)
            {
                
                //print_r($decorationPriceTotal[$quaValue->quab_quantity]);
                
                // $quantity[] = array($quaValue->quab_quantity);
                
                // if(!empty($prod->suppm_margin))
                //  {
                    
                //      if($prod->suppm_margin!='')
                //          {
                //              $totPrice = ($prod->suppm_margin * $quaValue->quab_price);
                //              $finalTot = number_format($totPrice,2);
                //          }elseif($prod->supp_margin!='' AND $prod->supp_margin!='0.00')
                //          {
                //              $totPrice = ($prod->supp_margin * $quaValue->quab_price);
                //              $finalTot = number_format($totPrice,2);
                //          }else
                //          {
                //              $totPrice = (1 * $quaValue->quab_price);
                //              $finalTot = number_format($totPrice,2);
                //          }
                //  }else{
                     
                //      if($prod->supp_margin!='' AND $prod->supp_margin!='0.00')
                //          {
                //              $totPrice = ($prod->supp_margin * $quaValue->quab_price);
                //              $finalTot = number_format($totPrice,2);
                //          }else
                //              {
                //                  $totPrice = (1 * $quaValue->quab_price);
                //                  $finalTot = number_format($totPrice,2);
                //              }
                //  }
                 
                //  $price[] = array($finalTot);
            }
            
            $html='';
            
            
    }
    
    public function decorationPrice (Request $request)
    {
        $DecoMarkup = DB::table('sysmaster')->select('sysm_value')->where('sysm_val_type','=','decoration')->where('sysm_def_id','=','decoration_markup')->first();
        $decoList_arr = json_decode($request->decoList, true);
        
        $allDecoration="";
        $decorationPriceTotal = array();$decCounter=0;
        foreach($decoList_arr as $key=>$value)
        {
            
            //dd($decoList_arr[0]["decoration_name"]);
            
            $allDecoration != "" && $allDecoration .= "</br>";
            $allDecoration .= $decoList_arr[$key]["decoration_name"];
            
            if($decCounter==0)
                $decorationPriceTotal[$value["q1"]] = ($value["p1"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q1"]] = ($value["p1"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q1"]];
            
            if($decCounter==0)
                $decorationPriceTotal[$value["q2"]] = ($value["p2"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q2"]] = ($value["p2"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q2"]];
                
            if($decCounter==0)
                $decorationPriceTotal[$value["q3"]] = ($value["p3"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q3"]] = ($value["p3"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q3"]];
                
            if($decCounter==0)
                $decorationPriceTotal[$value["q4"]] = ($value["p4"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q4"]] = ($value["p4"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q4"]];
                
            if($decCounter==0)
                $decorationPriceTotal[$value["q5"]] = ($value["p5"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q5"]] = ($value["p5"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q5"]];
                
            if($decCounter==0)
                $decorationPriceTotal[$value["q6"]] = ($value["p6"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q6"]] = ($value["p6"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q6"]];
            
            if($decCounter==0)
                $decorationPriceTotal[$value["q7"]] = ($value["p7"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q7"]] = ($value["p7"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q7"]];
                
            if($decCounter==0)
                $decorationPriceTotal[$value["q8"]] = ($value["p8"] * $DecoMarkup->sysm_value);
            else
                $decorationPriceTotal[$value["q8"]] = ($value["p8"] * $DecoMarkup->sysm_value) + $decorationPriceTotal[$value["q8"]];
            $decCounter++;
        }//dd($decorationPriceTotal);

        $qtyDetail_main =  DB::table('quantity_break')
                    ->select('quantity_break.*')
                    ->where('quab_product_code', $request->main_product_code)
                    ->where('quab_quantity','!=','0')->get();
        
        $qtyDetail_sub =  DB::table('quantity_break')
                          ->join('supplier_margin','suppm_code','=','quab_supplier_code')
                          ->select('quantity_break.*','supplier_margin.*')
                          ->where('quab_quantity_break_level','=',DB::raw("`suppm_break_level`"))
                          ->where('quab_product_code', $request->main_product_code)
                          ->where('quab_quantity','!=','0')->first();

        $main_table_th="";$main_table_td_1="";$main_table_td_2="";$main_table_="";
        if(!empty($qtyDetail_sub->suppm_margin)){
            foreach($qtyDetail_main as $key=>$value){
                if($request->decorationFlag == "true")
                    $decorationPlusMargin = $decorationPriceTotal[$value->quab_quantity];
                else
                    $decorationPlusMargin = 0;

                $totalPrice = number_format(($value->quab_price * $qtyDetail_sub->suppm_margin) + $decorationPlusMargin, 2);
                
                $main_table_th .= '<th align="center">'. $value->quab_quantity .'</th>';
                $main_table_ .='<th align="center" style="display:none;"><input name="decoName[]" value="'. $allDecoration .'"></th>';
                $main_table_td_1 .= "<td>". $totalPrice ."</td>";
                if(empty($main_table_td_2)){
                    $main_table_td_2 .= '<td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="'. $value->quab_quantity .'-'. $totalPrice .'" checked></td>';
                } else {
                    $main_table_td_2 .= '<td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="'. $value->quab_quantity .'-'. $totalPrice .'"></td>';
                }
            }
        } else {
            $product = DB::table('product')->select('prod_supp_margin')->where('prod_product_code','=', $request->main_product_code)->first();
                if(!empty($product->prod_supp_margin)){
                    foreach($qtyDetail_main as $key=>$value){ //dd($request->decorationFlag);
                        if($request->decorationFlag == "true")
                            $decorationPlusMargin = $decorationPriceTotal[$value->quab_quantity];
                        else
                            $decorationPlusMargin = 0;
                    
                        $totalPrice = number_format(($value->quab_price * $product->prod_supp_margin) + $decorationPlusMargin, 2);
                        
                        $main_table_th .= '<th align="center">'. $value->quab_quantity .'</th>';
                        $main_table_ .='<th align="center" style="display:none;"><input name="decoName[]" value="'. $allDecoration .'"></th>';
                        $main_table_td_1 .= "<td>". $totalPrice ."</td>";
                        if(empty($main_table_td_2)){
                            $main_table_td_2 .= '<td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="'. $value->quab_quantity .'-'. $totalPrice .'" checked></td>';
                        } else {
                            $main_table_td_2 .= '<td align="center"><input type="checkbox" id="quantity" name="quantity[]" value="'. $value->quab_quantity .'-'. $totalPrice .'"></td>';
                        }
                    }
                }
        }
        
        $main_table = '<table border="0" cellspacing="1" cellpadding="0" class="table" id="customers" style="font-size: 14px !important;">
                                    <thead>
                                        <tr>
                                            <th align="center"> Quantity </th>
                                            '. $main_table_th .'
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Unit Price</td>
                                            '. $main_table_td_1 .'
                                        </tr>
                                        <tr>
                                            <td>Select</td>
                                            '. $main_table_td_2 .'
                                        </tr>
                                        <tr style="display:none;">
                                            '. $main_table_ .'
                                        </tr>
                                    </tbody>
                                </table>';
                                
            echo $main_table;exit;
    }
    
    function multidiamentionalArraySearchByValue($id, $subKey, $array) { 
        /*this function will retun the key of an array by value */
       foreach ($array as $key => $val) { //return $id;
           if ($val->$subKey == $id) {
               return $key;
           }
       }
       return null;
    }
    
    public function BuyNow(Request $request, cart $cart)
    {
        if(!$request->session()->has('custom_session_key_11'))
        {
            $request->session()->put('custom_session_key_11', str_random(100));
        }

        $sessionId =  $request->session()->get('custom_session_key_11');
        
        if($request->quantity!="")
        {
            
            $d=0;
            foreach ($request->quantity as $breakQty=>$v)
            {
    
                $break = explode('-',$v);
                
                if(!empty($request->decoName[$breakQty]))
                {
                    $decoration = $request->decoName[$breakQty];
                }else{
                    $decoration = "";
                }
                          
                    $data1=array
                    (
                      'cart_session_id' => $sessionId,
                      'cart_product_code' =>$request->proCode,
                      'cart_decoration' =>$decoration,
                      'cart_product_qty' =>$break[0],
                      'cart_product_price' =>$break[1],
                      'cart_buy_now' =>'2',
                    );
                    
                    cart::insert($data1);
            }
            
        }
        
        if($request->customeQty!="")
        {
            foreach ($request->customeQty as $breakQty=>$cs)
            {
    
                $break = explode('-',$cs);
                
                if(!empty($request->decoName[$breakQty]))
                {
                    $decoration = $request->decoName[$breakQty];
                }else{
                    $decoration = "";
                }
                
                    $data1=array
                    (
                      'cart_session_id' => $sessionId,
                      'cart_product_code' =>$request->proCode,
                      'cart_decoration' =>$decoration,
                      'cart_product_qty' =>$break[0],
                      'cart_product_price' =>$break[1],
                      'cart_buy_now' =>'2',
                    );
                    
                    cart::insert($data1);
            }
        }
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return redirect()->route('ProductDetail',$request->proSeo)->with('message','Product added to Enquiry Basket');
    }
    
    public function searchProduct(Request $request)
    {
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();

        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        if($request->pagesize!='' && $request->session()->has('perPage'))
        {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');

        }elseif($request->pagesize!='' && !$request->session()->has('perPage')){
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        }
        elseif($request->pagesize=='' && $request->session()->has('perPage')){
            $pagination = $request->session()->get('perPage');
        }else{
            $pagination = 20;
        }
                    
        $catePro = DB::table('product')
                        ->join('category_and_products','catpro_prod_code','=','prod_product_code')
                        ->join('quantity_break', 'quab_product_code', '=', 'prod_product_code')
                        ->join('supplier','supp_code','=','prod_supplier_code')
                        ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price', 'quab_quantity','supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path')
                        ->whereRaw('quab_quantity = (SELECT MAX(quab_quantity) FROM quantity_break WHERE quab_product_code=prod_product_code)')
                        ->where('supp_flag','=','1')->where('catpro_flag','=','1')->where('prod_flag','=','1')
                        ->groupBy('prod_product_code');
        
        if(!empty($request->proName))
        {
            if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
            {
                $searchValue  = substr($request->proName,0,-1);
                $searchValue1 = $searchValue."_";
            }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
            {
                $searchValue = substr($request->proName,0,-2);
                $searchValue1 = $searchValue."_";
            }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
            {
                $searchValue = substr($request->proName,0,-3);
                $searchValue1 = $searchValue."_";
            }else
            {
                $searchValue = $request->proName;
                $searchValue1 = $searchValue."_";
            }
            
            $catePro = $catePro->where(function($query) use ($searchValue1, $searchValue) {
                        return $query->where('product_name','like',"%$searchValue%")
                            ->orWhere('prod_long_description','LIKE',"%$searchValue%")
                            ->orWhere('pro_ref_code','LIKE',"%$searchValue%");
                    });
        }
        
        if(!empty($request->range_1_min))
        {
            $catePro =  $catePro->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max]);
        }
        
        if(!empty($request->subCate))
        {
            $catePro = $catePro->where('catpro_sub_cat_one','=',$request->subCate);
        }
        
        if(!empty($request->suppCode))
        {
            $catePro = $catePro->where('prod_supplier_code','=',$request->suppCode);
        }
        
        $pagination = is_numeric($pagination) ? (int)$pagination : 20;
        $catePro = $catePro->paginate((int)$pagination);
        
        $catePro->appends(['proName'=>$request->proName,'subCate'=>$request->subCate,'suppCode'=>$request->suppCode,'range_1_min'=>$request->range_1_min,'range_1_max'=>$request->range_1_max]);

        $sysfromPrice = sysmaster::where('sysm_def_id','from_price')->first();

        $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return view('search_product')->with(['subCateList'=>$subCateList,'pro'=>$catePro,'subCate'=>$subCate,'cateInfo'=>$cate,'sysfromPrice'=>$sysfromPrice,'suppList'=>$suppList]);
    }

    // public function searchProduct(Request $request)
    // {

    //     $cate = DB::table('top_level_category')
    //         ->join('category_assign','top_cat_id','=','top_level_category.id')
    //         ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
    //         ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
    //         ->where('tolc_flag','=','1')
    //         ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
    //         ->get();

    //     $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

    //     $subCate = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();


    //     // if($request->pagesize!='' && $request->session()->has('perPage'))
    //     // {
    //     //     $request->session()->put('perPage', $request->pagesize);
    //     //     $pagination = $request->session()->get('perPage');

    //     // }elseif($request->pagesize!='' && !$request->session()->has('perPage')){
    //     //     $request->session()->put('perPage', $request->pagesize);
    //     //     $pagination = $request->session()->get('perPage');
    //     // }
    //     // elseif($request->pagesize=='' && $request->session()->has('perPage')){
    //     //     $pagination = $request->session()->get('perPage');
    //     // }else{
    //     //     $pagination = 12;
    //     // }


    //     if($request->range_1_min!="" && $request->subCate!="" && $request->proName!="" && $request->suppCode!="")
    //     {

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }


    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->where('supp_code','=',$request->suppCode)
    //             ->where(function($query) use ($searchValue1, $searchValue) {
    //                 return $query->where('product_name','like',"%$searchValue%")
    //                     ->orWhere('prod_product_code','LIKE',"%$searchValue%");
    //             })
    //             ->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();


    //         //dd($catePro);
    //     }else if($request->range_1_min!="" && $request->subCate!="" && $request->proName=="" && $request->suppCode!=""){

    //         //$price = explode('-',$request->proPrice);

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->where('supp_code','=',$request->suppCode)
    //             ->whereBetween(DB::raw( 'product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min!="" && $request->subCate=="" && $request->proName!="" && $request->suppCode!=""){

    //         //$price = explode('-',$request->proPrice);

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('supp_code','=',$request->suppCode)
    //             ->where(function($query) use ($searchValue1, $searchValue) {
    //                 return $query->where('product_name','like',"%$searchValue%")
    //                     ->orWhere('prod_product_code','LIKE',"%$searchValue%");
    //             })
    //             ->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min!="" && $request->subCate=="" && $request->proName!="" && $request->suppCode==""){

    //         //$price = explode('-',$request->proPrice);

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('product_name','like',"%$searchValue%")
    //             ->orWhere('prod_product_code','LIKE',"%$searchValue%")
    //             ->orWhere('prod_long_description','LIKE',"%$searchValue%")
    //             ->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min=="" && $request->subCate!="" && $request->proName!="" && $request->suppCode!=""){

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->where('prod_supplier_code','=',$request->suppCode)
    //             ->where(function($query) use ($searchValue1, $searchValue) {
    //                 return $query->where('product_name','like',"%$searchValue%")
    //                     ->orWhere('prod_product_code','LIKE',"%$searchValue%");
    //             })
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min!="" && $request->subCate!="" && $request->proName!="" && $request->suppCode==""){

    //         //$price = explode('-',$request->proPrice);

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }
            
            

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->where(function($query) use ($searchValue1, $searchValue) {
    //                 return $query->where('product_name','like',"%$searchValue%")
    //                     ->orWhere('prod_product_code','LIKE',"%$searchValue%")
    //                     ->orWhere('prod_long_description','LIKE',"%$searchValue%");
    //             })
    //             ->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min!="" && $request->subCate=="" && $request->proName=="" && $request->suppCode!="")
    //     {
    //         //$price = explode('-',$request->proPrice);

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('supp_code','=',$request->suppCode)
    //             ->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min=="" && $request->subCate!="" && $request->proName=="" && $request->suppCode!="")
    //     {
    //         //$price = explode('-',$request->proPrice);

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('supp_code','=',$request->suppCode)
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min=="" && $request->subCate=="" && $request->proName!="" && $request->suppCode!=""){

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->where('prod_supplier_code','=',$request->suppCode)
    //             ->where(function($query) use ($searchValue1, $searchValue) {
    //                 return $query->where('product_name','like',"%$searchValue%")
    //                     ->orWhere('prod_product_code','LIKE',"%$searchValue%");
    //             })
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min!="" && $request->subCate!="" && $request->proName=="" && $request->suppCode==""){

    //         //$price = explode('-',$request->proPrice);

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->whereBetween(DB::raw('product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('prod_product_code')
    //             ->orderBy('supp_seq_no','ASC')->orderBy('product_name','ASC')
    //             ->get();

    //     }else if($request->range_1_min=="" && $request->subCate=="" && $request->proName!="" && $request->suppCode==""){

    //         if(substr($request->proName,-1)=='s' or substr($request->proName,-1)=='S')
    //         {
    //             $searchValue  = substr($request->proName,0,-1);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-2)=='es' or substr($request->proName,-2)=='ES')
    //         {
    //             $searchValue = substr($request->proName,0,-2);
    //             $searchValue1 = $searchValue."_";
    //         }elseif(substr($request->proName,-3)=='ies' or substr($request->proName,-3)=='IES')
    //         {
    //             $searchValue = substr($request->proName,0,-3);
    //             $searchValue1 = $searchValue."_";
    //         }else
    //         {
    //             $searchValue = $request->proName;
    //             $searchValue1 = $searchValue."_";
    //         }

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->where('product_name','like',"%$searchValue%")
    //             ->orWhere('prod_product_code','LIKE',"%$searchValue%")
    //             ->orWhere('prod_long_description','LIKE',"%$searchValue%")
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min=="" && $request->subCate!="" && $request->proName=="" && $request->suppCode==""){

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->where('catpro_sub_cat_one','=',$request->subCate)
    //             ->groupBy('product_name')
    //             ->get();

    //     }else if($request->range_1_min!="" && $request->subCate=="" && $request->proName=="" && $request->suppCode=="")
    //     {

    //         //$price = explode('-',$request->proPrice);

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('quab_quantity','=',DB::raw('(select MAX(quab_quantity) FROM quantity_break where quab_product_code=prod_product_code GROUP BY quab_quantity limit 1)'))
    //             ->whereBetween(DB::raw( 'product.prod_from_price * supplier.supp_margin'), [$request->range_1_min, $request->range_1_max])
    //             ->groupBy('product_name')
    //             ->get();
    //     }else if($request->range_1_min=="" && $request->subCate=="" && $request->proName=="" && $request->suppCode!="")
    //     {

    //         $price = explode('-',$request->proPrice);

    //         $catePro =  DB::table('product')
    //             ->join('category_and_products','catpro_prod_code','=','prod_product_code')
    //             ->join('quantity_break','quab_product_code','=','prod_product_code')
    //             ->join('supplier','supp_code','=','prod_supplier_code')
    //             ->where('supp_code','=',$request->suppCode)
    //             ->groupBy('product_name')
    //             ->get();
    //     }
        
        
    //     $pro = array();

       
    //         foreach ($catePro as $cateProCode)
    //         {
    //             //dd($cateProCode);
    
    //             $max = DB::table('product')
    //                 ->select(['product.prod_product_code', DB::raw('MAX(quab_quantity) AS qty')])
    //                 ->LeftJoin('quantity_break', 'quab_product_code', '=', 'prod_product_code')
    //                 ->where('prod_product_code', '=', $cateProCode->catpro_prod_code)
    //                 ->get();
    
    
    //             foreach ($max as $wt)
    //             {
    //                 $maCode = DB::table('product')
    //                     ->join('quantity_break', 'quab_product_code', '=', 'prod_product_code')
    //                     ->join('supplier','supp_code','=','prod_supplier_code')
    //                     ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price', 'quab_quantity','supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path')
    //                     ->where('prod_product_code', '=', $wt->prod_product_code)
    //                     ->where('quab_quantity', '=', $wt->qty)->where('supp_flag','=','1')
    //                     ->groupBy('prod_product_code')
    //                     ->orderBy('supp_seq_no','ASC')->orderBy('product_name','ASC')
    //                     ->get();
    
    //                 array_push($pro, $maCode);
    
    //             }
    //         }

    //     $sysfromPrice = sysmaster::where('sysm_def_id','from_price')->first();

    //     $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();

    //     return view('search_product')->with(['subCateList'=>$subCateList,'pro'=>$pro,'subCate'=>$subCate,'cateInfo'=>$cate,'sysfromPrice'=>$sysfromPrice,'suppList'=>$suppList]);
    // }

    public function MainsearchProduct(Request $request)
    {
        $cate = DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
            ->where('tolc_flag','=','1')
            ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
            ->get();

        $suppList = DB::table('supplier')->where('supp_flag','=','1')->orderBy('supp_name','ASC')->get();

        if($request->viewmode!='' && $request->session()->has('pageView'))
        {
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');

        }elseif($request->viewmode!='' && !$request->session()->has('pageView')){
            $request->session()->put('pageView', $request->viewmode);
            $pageView = $request->session()->get('pageView');
        }
        elseif($request->viewmode=='' && $request->session()->has('pageView')){
            $pageView = $request->session()->get('pageView');
        }else{
            $pageView = "grid";
        }

        if($request->pagesize!='' && $request->session()->has('perPage'))
        {
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');

        }elseif($request->pagesize!='' && !$request->session()->has('perPage')){
            $request->session()->put('perPage', $request->pagesize);
            $pagination = $request->session()->get('perPage');
        }
        elseif($request->pagesize=='' && $request->session()->has('perPage')){
            $pagination = $request->session()->get('perPage');
        }else{
            $pagination = 12;
        }

        if(isset($request->orderby))
        {

            $sortArr = explode('-', $request->orderby);


            if ($sortArr[1] == "n") {

                if ($sortArr[0] != '' && $request->session()->has('sortName')) {
                    $request->session()->put('sortName', $sortArr[0]);
                    $sortName = $request->session()->get('sortName');

                } elseif ($sortArr[0] != '' && !$request->session()->has('sortName')) {
                    $request->session()->put('sortName', $sortArr[0]);
                    $sortName = $request->session()->get('sortName');
                } elseif ($sortArr[0] == '' && $request->session()->has('sortName')) {
                    $sortName = $request->session()->get('sortName');
                } else {
                    $sortName = "ASC";
                }
            }

            if ($sortArr[1] == "p") {
                if ($sortArr[0] != '' && $request->session()->has('sortPrice')) {
                    $request->session()->put('sortPrice', $sortArr[0]);
                    $sortPrice = $request->session()->get('sortPrice');

                } elseif ($sortArr[0] != '' && !$request->session()->has('sortPrice')) {
                    $request->session()->put('sortPrice', $sortArr[0]);
                    $sortPrice = $request->session()->get('sortPrice');
                } elseif ($sortArr[0] == '' && $request->session()->has('sortPrice')) {
                    $sortPrice = $request->session()->get('sortPrice');
                } else {
                    $sortPrice = "ASC";
                }
            }
        }else{
            $sortName = "ASC";
            $sortPrice = "ASC";
        }

        if($request->session()->get('sortName')!="")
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
                        ->join('product', 'prod_product_code', '=', 'catpro_prod_code')
                        ->join('supplier', 'supp_code', '=', 'prod_supplier_code')
                        ->select('prod_product_code', 'prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price', 'supp_margin', 'prod_supp_margin', 'prod_seo_title', 'supp_product_image_path')
                        ->where([
                                    ['supp_flag', '=', '1'],
                                    ['catpro_flag', '=', '1'],
                                    ['prod_flag', '!=', '0'],
                                ])
                        ->when($searchValue, function($query, $searchValue) {
                            $query->where(function($q) use ($searchValue) {
                                $q->where('prod_product_code', 'LIKE', "%$searchValue%")
                                  ->orWhere('product_name', 'LIKE', "%$searchValue%")
                                  ->orWhere('pro_ref_code', 'LIKE', "%$searchValue%");
                            });
                        })
                        ->groupBy('prod_product_code')
                        ->orderBy('product_name', $request->session()->get('sortName'))
                        ->orderBy('supp_seq_no', 'ASC')
                        ->orderBy('prod_product_code', 'ASC')
                        ->paginate($pagination);

            $pro->appends(['proSearch'=>$request->proSearch,'viewmode'=>$request->viewmode,'orderby'=>$request->orderby,'pagesize'=>$pagination]);

        }elseif ($request->session()->get('sortPrice')!="")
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
                ->select('prod_product_code','prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price','supp_margin','prod_supp_margin','prod_seo_title','supp_product_image_path')
               ->where([
                        ['supp_flag', '=', '1'],
                        ['catpro_flag', '=', '1'],
                        ['prod_flag', '!=', '0'],
                    ])
                    ->when($searchValue, function($query, $searchValue) {
                        $query->where(function($q) use ($searchValue) {
                            $q->where('prod_product_code', 'LIKE', "%$searchValue%")
                              ->orWhere('product_name', 'LIKE', "%$searchValue%")
                              ->orWhere('pro_ref_code', 'LIKE', "%$searchValue%");
                        });
                    })
                ->groupBy('prod_product_code')
                ->orderBy('prod_from_price',$request->session()->get('sortPrice'))->orderBy('supp_seq_no','ASC')->orderBy('prod_product_code','ASC')->paginate($pagination);

            $pro->appends(['proSearch'=>$request->proSearch,'viewmode'=>$request->viewmode,'orderby'=>$request->orderby,'pagesize'=>$pagination]);

        }else{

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
                    ->join('product', 'prod_product_code', '=', 'catpro_prod_code')
                    ->join('supplier', 'supp_code', '=', 'prod_supplier_code')
                    ->select('prod_product_code', 'prod_supplier_code', 'product_name', 'prod_image1', 'prod_from_price', 'supp_margin', 'prod_supp_margin', 'prod_seo_title', 'supp_product_image_path')
                    ->where([
                            ['supp_flag', '=', '1'],
                            ['catpro_flag', '=', '1'],
                            ['prod_flag', '!=', '0'],
                        ])
                    ->when($searchValue, function($query, $searchValue) {
                        $query->where(function($q) use ($searchValue) {
                            $q->where('prod_product_code', 'LIKE', "%$searchValue%")
                              ->orWhere('product_name', 'LIKE', "%$searchValue%")
                              ->orWhere('pro_ref_code', 'LIKE', "%$searchValue%");
                        });
                    })
                    ->groupBy('prod_product_code')
                    ->orderBy('supp_seq_no', 'ASC')
                    ->orderBy('prod_product_code', 'ASC')
                    ->orderBy('product_name', 'ASC')
                    ->paginate($pagination);

            $pro->appends(['proSearch'=>$request->proSearch,'orderby'=>$request->orderby,'pagesize'=>$pagination]);
        }

        $sysfromPrice = sysmaster::where('sysm_def_id','from_price')->first();

        $subCateList = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
        
        // Disconnect to close idle connection early
        DB::disconnect();

        return view('main_search_product')->with(['subCateList'=>$subCateList,'pro'=>$pro,'cateInfo'=>$cate,'sysfromPrice'=>$sysfromPrice,'suppList'=>$suppList]);

    }
}