<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Imports\ProductImport;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\QueryException;

use App\category_product;
use App\product;
use App\product_line;
use App\quantity_break;
use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;
use App\printed_type;
use App\supplier;
use App\category_assign;

class BulkUploadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
$product_code = product::where('prod_supplier_code',$request->supplier)->get();
        
        $supplierNameList = $request->supplier;

            foreach ($product_code as $proCode) 
            {
                        // feature product backup
                            DB::table('feature_product_list')->insert([
                                'fpl_sup_code' => $proCode->prod_supplier_code,
                                'fpl_pro_code' => $proCode->prod_product_code,
                                'fpl_flag' => $proCode->prod_new_arrival
                            ]);
                        
                        // deleting record start
                            DB::table('category_and_products')->where('catpro_prod_code','=',$proCode->prod_product_code)->delete();
                            DB::table('product_line')->where('prol_product_code','=',$proCode->prod_product_code)->delete();
                            DB::table('quantity_break')->where('quab_product_code','=',$proCode->prod_product_code)->delete();
                    }
                    
                    DB::table('product')->where('prod_supplier_code','=',$request->supplier)->delete(); // delete
        
        $supplier = DB::table('product_details')->select('supplier')->groupBy('supplier')->orderBy('id','ASC')->first();
        
        $supplierList = DB::table('product_details')->select('product_details.*')->where('supplier',$request->supplier)->orderBy('id')->get();
        
        $suppTotCount = count($supplierList);
        
         //dd($suppTotCount);
        
        $returnMessage = "";
            
                $supplierList1 = DB::table('supplier')->select('supp_code', 'supp_name')->where('supp_code', '=', $request->supplier)->where('supp_api_request','1')->get();
                    
                $supplierList2 = json_decode(json_encode($supplierList1) , true);
                
                //dd($supplierList2[0]["supp_code"]);

                if (!empty($supplierList2[0]["supp_code"]))
                {

                    $MaxId = DB::table('api_access_log')->where('aal_supplier', $supplierList2[0]["supp_code"])->max('aal_file_sequence_no');

                     if(empty($MaxId))
                        {
                            $MaxId = 1;
                        }

                    

                    $fileSequenceId = $MaxId;
                    
                    foreach($supplierList as $productList)
                    {
                        //dd($productList->Sub_Catergory);

                    if (!empty($productList)) 
                    {

                        /*------  Begin explode & check one or more sub categories assigned ------*/

                        if(!empty($productList->Sub_Catergory))
                            $subCateName = explode(',',$productList->Sub_Catergory);

                        /*------  END explode & check one or more sub categories assigned ------*/


                        /*------  Getting supplier code ------*/
                        $supplier = supplier::where('supp_code',$productList->supplier)->first();

                        /*------  Getting print type available or not ------*/
                        $printed = printed_type::where('printed_type',$productList->printtype)->first();

                        /*------  Checking product code is already available or not ------*/
                        $samPro =  product::where('prod_product_code',$productList->Item)->first();


                        /*------  Checking before insert product code not in there ------*/
                        if(empty($samPro))
                        {
                            /*------  Begin checking & getting print code ------*/
                            if(!empty($printed))
                            {
                                if($printed->id!='')
                                {
                                    $printType = $printed->id;
                                }
                            }else
                            {
                                try {
                                    $id = DB::table('printed_type')->insertGetId(array(
                                        'printed_type' => $productList->printtype,
                                    ));
                                } catch(QueryException $ex){
                                        //   dd($ex->getMessage());
                                        $myError = $ex->getMessage();
                                          DB::table('api_update_log')->insert(array(
                                            'supplier' => $supplierList2[0]["supp_code"],
                                            'pro_code' => $productList->Item,
                                            'type' => 'Data File Upload',
                                            'error' => $ex->getMessage(),
                                        ));

                                    }

                                if(!empty($id)) {
                                    $printType = $id;
                                }
                            }
                            /*------  End checking & getting print code ------*/

                            /*------  Begin checking & getting Supplier code ------*/
                            if(!empty($supplier))
                            {
                                $supplierCode = $supplier->supp_code;
                            }else{
                                try {
                                    $GetSuppId = DB::table('supplier')->insertGetId(array(
                                        'supp_code' => $productList->supplier,
                                        'supp_name' => $productList->supplier,
                                    ));
                                } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList->Item,
                                        'type' => 'Data File Upload',
                                        'error' => $ex->getMessage(),
                                    ));

                                }

                                $seleSuppCode = supplier::where('id',$GetSuppId)->first();

                                if(!empty($seleSuppCode))
                                {
                                    $supplierCode = $seleSuppCode->supp_code;
                                }
                            }
                            /*------  End checking & getting Supplier code ------*/

                            /*------  Begin Top category ID pick up according to Sub Category ------*/
                            foreach ($subCateName as $key=>$v)
                            {
                                // var_dump($v);
                                $mainCate = DB::table('top_level_category')
                                    ->select('top_level_category.id as topCate','sub_category_one.id as subCateOne','sub_category_two.id as subCateTwo')
                                    ->join('sub_category_one', 'sub_category_one.suco_top_cat_id', '=', 'top_level_category.id')
                                    ->join('sub_category_two', 'sub_category_two.suct_sub_cat_one_id', '=', 'sub_category_one.id')
                                    ->where('sub_category_one.suco_name', '=', $v)
                                    ->first();

                                /*------  Begin checking top level category available for related sub category ------*/
                                if(!empty($mainCate))
                                {
                                    $topCate    = $mainCate->topCate;
                                    $subCateOne = $mainCate->subCateOne;
                                    $subCateTwo = $mainCate->subCateTwo;

                                    /*------  Begin Category and Product assigning query ------*/
                                    try {
                                        DB::table('category_and_products')->insert(array(
                                            'catpro_prod_code' => $productList->Item,
                                            'catpro_main_cat_id' => $topCate,
                                            'catpro_sub_cat_one' => $subCateOne,
                                            'catpro_sub_cat_two' => $subCateTwo,
                                        ));
                                    } catch(QueryException $ex){
                                        //   dd($ex->getMessage());
                                        $myError = $ex->getMessage();
                                          DB::table('api_update_log')->insert(array(
                                            'supplier' => $supplierList2[0]["supp_code"],
                                            'pro_code' => $productList->Item,
                                            'type' => 'Data File Upload',
                                            'error' => $ex->getMessage(),
                                        ));
                                    }
                                //     /*------  End Category and Product assigning query ------*/

                                }else{

                            //     //     /*------  If Top Category not found assign to unassigned category ------*/
                                    $topCateName = top_level_category::where('tolc_name','Unassigned Categories')->first();

                                    if(!empty($topCateName))
                                    {
                                        $topCatID = $topCateName->id;
                                    }else
                                    {
                                        try {
                                            $topCatID = DB::table('top_level_category')->insertGetId(array(
                                                'tolc_name' => 'Unassigned Categories',
                                                'tolc_flag' => '3',
                                            ));
                                        } catch(QueryException $ex){
                                            //   dd($ex->getMessage());
                                            $myError = $ex->getMessage();
                                              DB::table('api_update_log')->insert(array(
                                                'supplier' => $supplierList2[0]["supp_code"],
                                                'pro_code' => $productList->Item,
                                                'type' => 'Data File Upload',
                                                'error' => $ex->getMessage(),
                                            ));

                                            
                                        }
                                    }

                                //     /*------  If Sub Category One not found assign to Sub Category One Name ------*/
                                    if(!empty($topCatID))
                                    {
                                        $topCate    = $topCatID;

                                        $subCat = sub_category_one::where('suco_name',$v)->first();

                                        if(!empty($subCat))
                                        {
                                            $subCateOne = $subCat->id;
                                            $SubCoteOneId = $subCat->id;
                                        }else
                                        {
                                            try {
                                                $SubCoteOneId = DB::table('sub_category_one')->insertGetId(array(
                                                    'suco_top_cat_id' => $topCatID,
                                                    'suco_name' => $v,
                                                    'suco_image'=> $productList->supplier.'/'.$productList->Item,
                                                ));
                                            } catch(QueryException $ex){
                                                //   dd($ex->getMessage());
                                                $myError = $ex->getMessage();
                                                  DB::table('api_update_log')->insert(array(
                                                    'supplier' => $supplierList2[0]["supp_code"],
                                                    'pro_code' => $productList->Item,
                                                    'type' => 'Data File Upload',
                                                    'error' => $ex->getMessage(),
                                                ));

                                                
                                            }
                                        }
                                    }

                            //     //     /*------  If Sub Category Two not found assign to Default SubCate Two ------*/
                                    if(!empty($SubCoteOneId))
                                    {
                                        $subCateOne = $SubCoteOneId;
                                        try {
                                            $SubCoteTwoId = DB::table('sub_category_two')->insertGetId(array(
                                                'suct_top_cat_id' => $topCatID,
                                                'suct_sub_cat_one_id' => $SubCoteOneId,
                                                'suct_name' => 'Default SubCate Two',
                                            ));
                                        } catch(QueryException $ex){
                                            //   dd($ex->getMessage());
                                            $myError = $ex->getMessage();
                                              DB::table('api_update_log')->insert(array(
                                                'supplier' => $supplierList2[0]["supp_code"],
                                                'pro_code' => $productList->Item,
                                                'type' => 'Data File Upload',
                                                'error' => $ex->getMessage(),
                                            ));

                                           
                                        }
                                    }

                                    if(!empty($SubCoteTwoId))
                                    {
                                        $subCateTwo = $SubCoteTwoId;
                                    }

                            //     //     /*------  Begin Category and Product assigning query ------*/
                                    try {
                                        DB::table('category_and_products')->insert(array(
                                            'catpro_prod_code' => $productList->Item,
                                            'catpro_main_cat_id' => $topCatID,
                                            'catpro_sub_cat_one' => $SubCoteOneId,
                                            'catpro_sub_cat_two' => $subCateTwo,
                                        ));
                                    } catch(QueryException $ex){
                                        //   dd($ex->getMessage());
                                        $myError = $ex->getMessage();
                                          DB::table('api_update_log')->insert(array(
                                            'supplier' => $supplierList2[0]["supp_code"],
                                            'pro_code' => $productList->Item,
                                            'type' => 'Data File Upload',
                                            'error' => $ex->getMessage(),
                                        ));

                                    }
                            //         /*------  End Category and Product assigning query ------*/
                                 }
                            //     /*------  END checking top level category available for related sub category ------*/
                             }
                            /*------  End Top category ID pick up according to Sub Category ------*/
                            
                            //dd($productList->Q1);

                            /*------  Begin Quantity Break assigning query ------*/
                            $qtyIndexCount = 8;
                            $priIndexCount = 8;
                            unset($insertQty);
                            for($q=1;$q<=8;$q++)
                            {
                                $containterQty = "Q".$q;
                                $containterPri = "P".$q;
                                //dd($productList->$containter);
                                $insertQty[] = array(
                                    'quab_product_code' => $productList->Item,
                                    'quab_supplier_code' => $productList->supplier,
                                    'quab_quantity_break_level'=> $q,
                                    'quab_printed' =>  $productList->Isprinted1,
                                    'quab_quantity' => $productList->$containterQty,
                                    'quab_price' => $productList->$containterPri,
                                );
                                 
                            }
                            /*------  End Quantity Break assigning query ------*/

                            /*------  Begin Product Line assigning query ------*/
                            unset($insert_prol);
                            $insert_prol[] = array(
                                'prol_product_code' => $productList->Item,
                                'prol_printed' => $productList->Isprinted1,
                                'prol_color' => $productList->Item_Colour,
                            );
                            /*------  End Product Line assigning query ------*/

                            /*------  Begin Product assigning query ------*/

                            $supplierCode = $productList->supplier;

                            $thumImagePath = "product_images/thum_images/$supplierCode/".$productList->image;
                            $largeImagePath = "product_images/large_images/$supplierCode/".$productList->img2;

                            //$seoTitle = str_replace(' ','-',$rowNumber[3]);
                            unset($insert_data);
                            $insert_data[] = array(
                                'prod_product_code'         => $productList->Item,
                                'prod_supplier_code'        => $productList->supplier,
                                'product_name'              => $productList->Name,
                                'prod_short_description'    => $productList->Name,
                                'prod_long_description'     => $productList->Long_Description,
                                'prod_printed'              => $productList->Isprinted1,
                                'prod_printed_type'         => $printType,
                                'prod_image1'               => $thumImagePath,
                                'prod_image2'               => $largeImagePath,
                                'prod_image3'               => $productList->img3,
                                'prod_seo_title'            => $productList->Item,
                            );

                            /*------  End Product assigning query ------*/

                            /*------  Begin Category Assign assigning query ------*/
                            if($topCate!='' )
                            {
                                $cateAssign = category_assign::where('top_cat_id','=',$topCate)->where('sub_cat_one_id','=',$subCateOne)->first();
                            }else{
                                $cateAssign = category_assign::where('top_cat_id','=',$topCatID)->where('sub_cat_one_id','=',$SubCoteOneId)->first();
                            }

                            if(empty($cateAssign))
                            {
                                if($topCate!='')
                                {
                                    $topCateIds = $topCate;
                                    $subCatIds = $subCateOne;
                                }else{
                                    $topCateIds= $topCatID;
                                    $subCatIds = $SubCoteOneId;
                                }

                                try {
                                    DB::table('category_assign')->insert(array(
                                        'top_cat_id'=> $topCateIds,
                                        'sub_cat_one_id' => $subCatIds,
                                        'sub_cat_two_id' => '0',
                                    ));
                                } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList->Item,
                                        'type' => 'Data File Upload',
                                        'error' => $ex->getMessage(),
                                    ));

                                    
                                }
                            }
                            /*------  End Category Assign assigning query ------*/
                        }

                        if(!empty($insert_data))
                        {
                            try {
                                DB::table('product')->insertOrIgnore($insert_data);
                            } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList->Item,
                                        'type' => 'Data File Upload',
                                        'error' => $ex->getMessage(),
                                    ));

                                    
                                }
                        }

                        if(!empty($insertQty))
                        {
                            try {
                                quantity_break::insert($insertQty);
                            } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList->Item,
                                        'type' => 'Data File Upload',
                                        'error' => $ex->getMessage(),
                                    ));

                                }
                        }

                        if(!empty($insert_prol))
                        {
                            try {
                                product_line::insert($insert_prol);
                            } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList->Item,
                                        'type' => 'Data File Upload',
                                        'error' => $ex->getMessage(),
                                    ));

                                }
                        }

                        /* SEO URL Update Function */

                        $productName = trim($productList->Name);

                        $proName = str_replace(' ','-',$productName);
                        $proName1 = str_replace('--','-',$proName);
                        $proName2 = str_replace('---','-',$proName1);
                        $proName3 = str_replace('&','and',$proName2);
                        $proName4 = str_replace('%','',$proName3);
                        $proName5 = str_replace('/','-',$proName4);
                        $proName6 = str_replace('--','-',$proName5);
                        $proName7 = str_replace( array( '\'', '"',',' , ';', '<', '>','(',')','$','#','.','@','+','?',":-",'---'), '', $proName6);
                        $proName8 = str_replace('"','-',$proName7);
                        $proName9 = str_replace( array( '\'', '"',',' , ';', '<', '>','(',')','$','#','.','@','+','?',":-",'---'), '', $proName8);

                    try
                    {
                        product::where('product_name', $productList->Name)->where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])
                        ->where('prod_seo_title','=',$productList->Item)
                        ->update([
                                'prod_seo_title' => $proName9,
                                ]);

                    }catch(QueryException $e)
                        {
                            if($e->errorInfo[1] == 1062 || $e->errorInfo[1] == 23000)
                            {
                                    $duplicateTitle = DB::table('duplicate_seo_title')
                                                      ->select(DB::raw('COUNT(seo_title) as count'))
                                                      ->where('seo_title','=',"$proName9")->first();

                                    $totalCount = $duplicateTitle->count;
                                    $finalCount = ($totalCount+1);

                                    
                                    if($totalCount=="" || $totalCount=="null")
                                        {
                                            DB::table('duplicate_seo_title')->insert(array(
                                                'seo_title'=> $proName9,
                                                'supp_code'=> $supplierList2[0]["supp_code"],
                                                'tot_count' => $finalCount,
                                            ));
                                        }else{
                                            DB::table('duplicate_seo_title')->where('seo_title','=',$proName9)->update([
                                                'tot_count' => $finalCount,
                                            ]);
                                        }
                                    
                                 

                                 $proName10 = $proName9."-".$finalCount;

                            

                                    product::where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])->where('prod_seo_title','=',$productList->Item)
                                        ->update([
                                            'prod_seo_title' => $proName10,
                                        ]);
                            } else {
                                throw $e;
                            }
                        }

                    /* SEO URL Update Function */


                    }

                    }
                    
                    /*
                        ****** feature product update start **
                    */
                    $feature_product_list__ = DB::table('feature_product_list')->where('fpl_sup_code',$supplierList2[0]["supp_code"])->get();
                    foreach($feature_product_list__ as $feature_product_list_values){
                        DB::table('product')
                        ->where('prod_supplier_code','=', $feature_product_list_values->fpl_sup_code)
                        ->where('prod_product_code','=', $feature_product_list_values->fpl_pro_code)
                        ->update([
                            'prod_new_arrival' => $feature_product_list_values->fpl_flag
                        ]);
                    }
                    DB::table('feature_product_list')->where('fpl_sup_code',$supplierList2[0]["supp_code"])->delete();
                    
                    /*
                        **** feature product update end here ***
                    */

                      /* Minimum From Price Updating function */


                        try
                        {

                           $select = quantity_break::where('quab_price','!=','0')->where('quab_supplier_code', '=', $supplierList2[0]["supp_code"])
                                      ->select('quab_product_code','quab_supplier_code',DB::raw('MAX(quab_quantity_break_level) as brekLevel'),DB::raw('MAX(quab_quantity) as maxQty'),DB::raw('MIN(quab_price) as MinPrice'))
                                      ->groupBy('quab_product_code')->get();
                                      
                            
                            foreach($select as $value)
                            {
                                DB::table('from_price_temp')->insert(array(
                                    'pro_code' => $value->quab_product_code,
                                    'supplier' => $value->quab_supplier_code,
                                    'break_level' => $value->brekLevel,
                                    'qty' => $value->maxQty,
                                    'price' => $value->MinPrice,
                                ));
                            }
                            
                            $seleMargin = DB::table('supplier')->select('supp_margin')
                                            ->where('supp_code','=',$supplierList2[0]["supp_code"])->get();
                            
                            foreach ($seleMargin as $suppM)
                            {
                                DB::table('product as p')->where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])
                                        ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                                        ->update([ 'p.prod_from_price' => DB::raw("`fp`.`price`"),
                                                   'p.prod_max_qty' => DB::raw("`fp`.`qty`"),
                                                   'p.prod_break_level' => DB::raw("`fp`.`break_level`"),
                                                   'p.prod_supp_margin' => $suppM->supp_margin 
                                                ]);   
                            }
                            DB::table('from_price_temp')->delete();

                        } catch(QueryException $ex)
                            {
                                 dd($ex->getMessage());
                                $myError = $ex->getMessage();
                                  DB::table('api_update_log')->insert(array(
                                    'supplier' => $supplierList2[0]["supp_code"],
                                    'pro_code' => $productList->Item,
                                    'type' => 'Data File Upload',
                                    'error' => $ex->getMessage(),
                                ));

                            }



                    /* Minimum From Price Updating function */

                     /* Site Access Log */

                        $AccessSeo =  DB::table('product')->select(DB::raw('count(*) as seocount'))
                                        ->where('prod_seo_title','!=','')
                                        ->where('prod_supplier_code','=',$supplierList2[0]["supp_code"])->first();

                        $AccessMini =  DB::table('product')->select(DB::raw('count(*) as minicount'))
                                        ->where('prod_from_price','!=','')
                                        ->where('prod_supplier_code','=',$supplierList2[0]["supp_code"])->first();

                        if($AccessSeo->seocount!="")
                        {

                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=> $fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Data FIle',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$suppTotCount,
                                ));

                        }else{
                             DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Data FIle',
                                    'aal_status' => "Failed",
                                ));
                        }

                        if($AccessMini->minicount!="")
                        {

                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Data FIle',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$suppTotCount,
                                ));

                        }else{
                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Data FIle',
                                    'aal_status' => "Failed",
                                ));
                        }


                         DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Data Request",
                                    'aal_type' => 'Data FIle',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$suppTotCount,
                                ));


                    /* Site Access Log */


                    $returnMessage .= "<div> Supplier : ".$supplierList2[0]["supp_code"].". Record Imported: ".$suppTotCount."</div>";
                    
                    return redirect()->back()->with(['message'=>$returnMessage,'supplier'=>$supplier]);

                }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["supplierList"] = DB::table('product_details')->select('supplier')->groupBy('supplier')->orderBy('id','ASC')->get();
        $arr["supplier"] = DB::table('supplier')->select('supp_code','supp_name')->groupBy('supp_code')->orderBy('id','ASC')->get();
        return view('backend.products.bulk')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param $collection
     * @return void
     */
    public function store(Request $request)
    {

       $import = new ProductImport;

        $productCount = Excel::toArray($import, $request->file('bulk_upload'));

        $totProdCount = count($productCount[0]);
        $supplier = $productCount[0][0]["supplier"];

        /*------ Begin DELETE Products with Supplier wise -------*/

        $productDelete = product::where('prod_supplier_code',$productCount[0][0]["supplier"])->get();

        foreach ($productDelete as $proCodeDel)
        {
            DB::table('category_and_products')->where('catpro_prod_code','=',$proCodeDel->prod_product_code)->delete();
            DB::table('product_line')->where('prol_product_code','=',$proCodeDel->prod_product_code)->delete();
            DB::table('quantity_break')->where('quab_product_code','=',$proCodeDel->prod_product_code)->delete();
        }
        DB::table('product')->where('prod_supplier_code','=',$productCount[0][0]["supplier"])->delete();

        /*------ End DELETE Products with Supplier wise -------*/

        Excel::import($import, $request->file('bulk_upload'));

        return redirect()->back()->with(['Success'=>'Excel File Successfully Uploaded','RowCount'=>$totProdCount,'supplier'=>$supplier]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
