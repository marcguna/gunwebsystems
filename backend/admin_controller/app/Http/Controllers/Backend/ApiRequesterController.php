<?php

namespace App\Http\Controllers\Backend;

use App\category_assign;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

use App\product;
use App\product_line;
use App\quantity_break;
use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;
use App\supplier;
use App\Decoration;
use App\printed_type;
use App\from_price_temp;
use App\sysmaster;


use Illuminate\Support\Facades\Http;

class ApiRequesterController extends Controller
{
    public function index(Request $request)
    {
        $supplierList = DB::table('supplier')->select('supp_code', 'supp_name')->where('supp_api_request','1')->orderBy('supp_name')->get();

        $supplierViewList = Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get('https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/supplierProvider/supplierProvider')->json();
     
        return view ('backend.apiCall.requestProduct')->with(['supplierList'=>$supplierList]);
    }

    public function getProductDetailsBySupplierCode(Request $request)
    {

        $returnMessage = "";

        if ($request->supplier != 'all_supplier')
        {
            
            //dd($supplierNameList);

            $supplierList = DB::table('supplier')->select('supp_code', 'supp_name')->where('supp_api_request','1')->orderBy('supp_name')->get();
            $failierUpdateForCS = "";
            
            foreach($request->supplier as $supplierNameList)
            {

            $MaxId = DB::table('api_access_log')->where('aal_supplier', $supplierNameList)->max('aal_file_sequence_no');

             if(empty($MaxId))
                {
                    $MaxId = 1;
                }

            $supplierName = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/supplierProductProvider/'.$supplierNameList.'/'.$MaxId.'/Micro_Marketing_Australia/Manual_Single';

            $productList = Http::withHeaders([
                                            'accept' => 'application/json',
                                            'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                          ])->get($supplierName)->json();

            
            if(empty($productList))
                    {
                        $returnMessage .= "<div>Supplier : ".$supplierNameList.". Record Imported: Product does not found </div>" ;

                        continue;
                    }

                    if(!empty($productList["Message"]))
                    {
                        $returnMessage .= "<div>Supplier : ".$supplierNameList.". Record Imported: ".$productList["Message"]."</div>";

                        continue;
                    }

            $product_code = product::where('prod_supplier_code',$supplierNameList)->get();

            foreach ($product_code as $proCode) {
                        // feature product backup
                            DB::table('feature_product_list')->insert([
                                'fpl_sup_code' => $proCode->prod_supplier_code,
                                'fpl_pro_code' => $proCode->prod_product_code,
                                'fpl_flag' => $proCode->prod_new_arrival,
                                'fpl_display_flag' => $proCode->prod_flag
                            ]);
                        // delete backup data
                            DB::table('category_and_products_backup')->where('catpro_prod_code','=',$proCode->prod_product_code)->delete();
                            DB::table('product_line_backup')->where('prol_product_code','=',$proCode->prod_product_code)->delete();
                            DB::table('quantity_break_backup')->where('quab_product_code','=',$proCode->prod_product_code)->delete();
                        // getting the backup start
                            $prod_product_code = $proCode->prod_product_code;
                            DB::statement("INSERT INTO `category_and_products_backup` SELECT * FROM `category_and_products` WHERE `catpro_prod_code` = '$prod_product_code'");
                            DB::statement("INSERT INTO `product_line_backup` SELECT * FROM `product_line` WHERE `prol_product_code` = '$prod_product_code'");
                            DB::statement("INSERT INTO `quantity_break_backup` SELECT * FROM `quantity_break` WHERE `quab_product_code` = '$prod_product_code'");
                        // geting the backup end
                        // deleting record start
                            DB::table('category_and_products')->where('catpro_prod_code','=',$proCode->prod_product_code)->delete();
                            DB::table('product_line')->where('prol_product_code','=',$proCode->prod_product_code)->delete();
                            DB::table('quantity_break')->where('quab_product_code','=',$proCode->prod_product_code)->delete();
                    }
                    
                    DB::table('product_backup')->where('prod_supplier_code','=',$supplierNameList)->delete();
                    try {
                    DB::statement("INSERT INTO `product_backup` SELECT * FROM `product` WHERE `prod_supplier_code` = '$supplierNameList'"); // backup 
                    } catch(QueryException $ex){
                                DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierNameList,
                                    'aal_process' => "Backup Failier",
                                    'aal_type' => 'Cron Upload',
                                    'aal_status' => "Failed",
                                ));
                        /***** 
                             * 
                             * ithula duplicate issue wanda athukku karanam product backup table la yekanawe veroru supplier product seo title ore mathika irukathutha karanam
                             * 
                             */
                                $failierUpdateForCS = "BackupFailed";
                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/SuccesBackupFailed';
                                $finalResponse = Http::withHeaders([
                                                'accept' => 'application/json',
                                                'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                              ])->get($errorFeeedBackBrand)->json();
                    }
                    DB::table('product')->where('prod_supplier_code','=',$supplierNameList)->delete(); // delete
                    
                    //dd($productList);
            
            $count = 0;
            $totCount = (count($productList) - 1);
            for($row=0;$row < $productList["records"];$row++)
            {
                if (!empty($productList[$row])) {
                    

                    /*------  Begin explode & check one or more sub categories assigned ------*/

                    if(!empty($productList[$row]["Sub_Catergory"]))
                        $subCateName = explode(',',$productList[$row]["Sub_Catergory"]);

                    /*------  END explode & check one or more sub categories assigned ------*/



                    /*------  Getting supplier code ------*/
                    $supplier = supplier::where('supp_code',$productList[$row]["supplier"])->first();

                    /*------  Getting print type available or not ------*/
                    $printed = printed_type::where('printed_type',$productList[$row]["printtype"])->first();

                    /*------  Checking product code is already available or not ------*/
                    $samPro =  product::where('prod_product_code',$productList[$row]["Item"])->first();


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
                                    'printed_type' => $productList[$row]["printtype"],
                                ));
                            } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierNameList,
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                    'supp_code' => $productList[$row]["supplier"],
                                    'supp_name' => $productList[$row]["supplier"],
                                ));
                            } catch(QueryException $ex){
                                //   dd($ex->getMessage());
                                $myError = $ex->getMessage();
                                  DB::table('api_update_log')->insert(array(
                                    'supplier' => $supplierNameList,
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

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
                                        'catpro_prod_code' => $productList[$row]["Item"],
                                        'catpro_main_cat_id' => $topCate,
                                        'catpro_sub_cat_one' => $subCateOne,
                                        'catpro_sub_cat_two' => $subCateTwo,
                                    ));
                                } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierNameList,
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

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
                                            'supplier' => $supplierNameList,
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Manual Update',
                                            'error' => $ex->getMessage(),
                                        ));

                                        $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                        Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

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

                                            $seoSubCate = str_replace(' ','-',$v);

                                            $SubCoteOneId = DB::table('sub_category_one')->insertGetId(array(
                                                'suco_top_cat_id' => $topCatID,
                                                'suco_name' => $v,
                                                'suco_seo_title' => $seoSubCate,
                                                'suco_image'=> $productList[$row]["supplier"].'/'.$productList[$row]["Item"],
                                            ));
                                        } catch(QueryException $ex){
                                            //   dd($ex->getMessage());
                                            $myError = $ex->getMessage();
                                              DB::table('api_update_log')->insert(array(
                                                'supplier' => $supplierNameList,
                                                'pro_code' => $productList[$row]["Item"],
                                                'type' => 'Manual Update',
                                                'error' => $ex->getMessage(),
                                            ));

                                            $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                            Http::withHeaders([
                                                'accept' => 'application/json',
                                                'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                              ])->get($errorFeeedBackBrand)->json();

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
                                            'supplier' => $supplierNameList,
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Manual Update',
                                            'error' => $ex->getMessage(),
                                        ));

                                        $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                        Http::withHeaders([
                                            'accept' => 'application/json',
                                            'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                          ])->get($errorFeeedBackBrand)->json();

                                    }
                                }

                                if(!empty($SubCoteTwoId))
                                {
                                    $subCateTwo = $SubCoteTwoId;
                                }

                        //     //     /*------  Begin Category and Product assigning query ------*/
                                try {
                                    DB::table('category_and_products')->insert(array(
                                        'catpro_prod_code' => $productList[$row]["Item"],
                                        'catpro_main_cat_id' => $topCatID,
                                        'catpro_sub_cat_one' => $SubCoteOneId,
                                        'catpro_sub_cat_two' => $subCateTwo,
                                    ));
                                } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierNameList,
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

                                }
                        //         /*------  End Category and Product assigning query ------*/
                             }
                        //     /*------  END checking top level category available for related sub category ------*/
                         }
                        /*------  End Top category ID pick up according to Sub Category ------*/


                        /*------  Begin Quantity Break assigning query ------*/
                        $qtyIndexCount = 8;
                        $priIndexCount = 8;
                        unset($insertQty);
                        for($q=1;$q<=8;$q++)
                        {
                            $insertQty[] = array(
                                'quab_product_code' => $productList[$row]["Item"],
                                'quab_supplier_code' => $productList[$row]["supplier"],
                                'quab_quantity_break_level'=> $q,
                                'quab_printed' =>  $productList[$row]["Isprinted1"],
                                'quab_quantity' => $productList[$row]["Q".$q],
                                'quab_price' => $productList[$row]["P".$q],
                            );
                            // $qtyIndexCount+=2;
                            // $priIndexCount+=2;
                        }
                        /*------  End Quantity Break assigning query ------*/

                        /*------  Begin Product Line assigning query ------*/
                        unset($insert_prol);
                        $insert_prol[] = array(
                            'prol_product_code' => $productList[$row]["Item"],
                            'prol_printed' => $productList[$row]["Isprinted1"],
                            'prol_color' => $productList[$row]["Item_Colour"],
                        );
                        /*------  End Product Line assigning query ------*/

                        /*------  Begin Product assigning query ------*/

                        $supplierCode = $productList[$row]["supplier"];

                        $thumImagePath = "product_images/thum_images/$supplierCode/".$productList[$row]["image"];
                        $largeImagePath = "product_images/large_images/$supplierCode/".$productList[$row]["img2"];

                        //$seoTitle = str_replace(' ','-',$rowNumber[3]);
                        
                        // product reference code check start
                        // $referenceCode = $this->checkreferencecodedup($this->randomcodegenerator(8));
                        $refPRoCode = preg_replace('/[^A-Za-z0-9]/', '', $productList[$row]["Item"]);
                        $referenceCode = $this->generateReferenceCode($refPRoCode);
                            
                        unset($insert_data);
                        $insert_data[] = array(
                            'prod_product_code'         => $productList[$row]["Item"],
                            'prod_supplier_code'        => $productList[$row]["supplier"],
                            'product_name'              => $productList[$row]["Name"],
                            'prod_short_description'    => $productList[$row]["Name"],
                            'prod_long_description'     => $productList[$row]["Long_Description"],
                            'prod_printed'              => $productList[$row]["Isprinted1"],
                            'prod_printed_type'         => $printType,
                            'prod_decoration_type'      => $productList[$row]["printtype"],
                            'prod_image1'               => $thumImagePath,
                            'prod_image2'               => $largeImagePath,
                            'prod_image3'               => $productList[$row]["img3"],
                            'prod_seo_title'            => $productList[$row]["Item"],
                            'pro_ref_code'              => $referenceCode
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
                                    'supplier' => $supplierNameList,
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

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
                                    'supplier' => $supplierNameList,
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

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
                                    'supplier' => $supplierNameList,
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                    'supplier' => $supplierNameList,
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
                            }
                    }

                    /* SEO URL Update Function */

                        $productName = trim($productList[$row]["Name"]);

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
                        product::where('product_name', $productList[$row]["Name"])->where('prod_supplier_code', '=', $supplierNameList)
                        ->where('prod_seo_title','=',$productList[$row]["Item"])
                        ->update([
                                'prod_seo_title' => $proName9,
                                ]);

                    }catch(QueryException $e)
                        {
                            if($e->errorInfo[1] == 1062)
                            {
                                
                                    $duplicateTitle = DB::table('duplicate_seo_title')
                                                    ->select('duplicate_seo_title.*',DB::raw("MAX(tot_count) as count"))
                                                    ->where('seo_title','=',$proName9)
                                                    ->first();

                                    $totalCount = $duplicateTitle->count;
                                    $finalCount = ($totalCount+1);
                                    
                                    if($totalCount=="" || $totalCount=="null")
                                    {
                                        DB::table('duplicate_seo_title')->insert(array(
                                            'seo_title'=> $proName9,
                                            'supp_code'=> $supplierNameList,
                                            'tot_count' => $finalCount,
                                        ));
                                    }else{
                                        DB::table('duplicate_seo_title')->where('seo_title','=',$proName9)->update([
                                            'tot_count' => $finalCount,
                                        ]);
                                    }
    
                                    $proName10 = $proName9."-".$finalCount;
    
                                    product::where('prod_supplier_code', '=', $supplierNameList)->where('prod_seo_title','=',$productList[$row]["Item"])
                                        ->update([
                                            'prod_seo_title' => $proName10,
                                        ]);
                                    
                            } else {
                                throw $e;
                            }
                        }

                    /* SEO URL Update Function */


                } $count++;
            }
            
            
            /*
                        ****** feature product update start **
                    */
                    $feature_product_list__ = DB::table('feature_product_list')->where('fpl_sup_code',$supplierNameList)->get();
                    foreach($feature_product_list__ as $feature_product_list_values){
                        DB::table('product')
                        ->where('prod_supplier_code','=', $feature_product_list_values->fpl_sup_code)
                        ->where('prod_product_code','=', $feature_product_list_values->fpl_pro_code)
                        ->update([
                            'prod_new_arrival' => $feature_product_list_values->fpl_flag,
                            'prod_flag' => $feature_product_list_values->fpl_display_flag
                        ]);
                    }
                    
                    // DB::table('feature_product_list')->where('fpl_sup_code',$supplierNameList)->delete();
                    
                    /*
                        **** feature product update end here ***
                    */
                    

                    /* Minimum From Price Updating function */


                        try
                        {

                           $select = quantity_break::where('quab_price','!=','0')->where('quab_supplier_code', '=', $supplierNameList)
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
                                        'supplier_margin' => $supplier->supp_margin,
                                    ));
                            }
                            
                            
                            DB::table('product as p')->where('prod_supplier_code', '=',$supplierNameList)
                                    ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                                    ->update([ 'p.prod_from_price' => DB::raw("`fp`.`price`"),
                                               'p.prod_max_qty' => DB::raw("`fp`.`qty`"),
                                               'p.prod_break_level' => DB::raw("`fp`.`break_level`"),
                                               'p.prod_supp_margin' => DB::raw("`fp`.`supplier_margin`"),
                                            ]);   
                                
                            DB::table('from_price_temp')->delete();

                        } catch(QueryException $ex)
                            {
                                 dd($ex->getMessage());
                                $myError = $ex->getMessage();
                                  DB::table('API_update_log')->insert(array(
                                    'supplier' => $supplierList2[0]["supp_code"],
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual All Supplier Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

                            }



                    /* Minimum From Price Updating function */


                    /* Site Access Log */

                        $AccessSeo =  DB::table('product')->select(DB::raw('count(*) as seocount'))
                                        ->where('prod_seo_title','!=','')
                                        ->where('prod_supplier_code','=',$supplierNameList)->first();

                        $AccessMini =  DB::table('product')->select(DB::raw('count(*) as minicount'))
                                        ->where('prod_from_price','!=','')
                                        ->where('prod_supplier_code','=',$supplierNameList)->first();

                        if($AccessSeo->seocount!="")
                        {

                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierNameList,
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Manual',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$count,
                                ));

                        }else{
                             DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierNameList,
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Manual',
                                    'aal_status' => "Failed",
                                ));
                        }

                        if($AccessMini->minicount!="")
                        {

                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierNameList,
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Manual',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$count,
                                ));

                        }else{
                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierNameList,
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Manual',
                                    'aal_status' => "Failed",
                                ));
                        }

                        //var_dump($AccessSeo->seocount);


                         DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierNameList,
                                    'aal_process' => "Data Request",
                                    'aal_type' => 'Manual',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$count,
                                ));


                    /* Site Access Log */
                    
                    $returnMessage .= "<div> Supplier : ".$supplierNameList.". Record Imported: ".$row."</div>"  ;

            $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Success'.$failierUpdateForCS;
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
                                      
            }

            //$returnValue = 'Record Imported: '.$count;

            return view ('backend.apiCall.requestProduct')->with(['supplierList'=>$supplierList, 'message'=>$returnMessage,'supplier'=>$supplierNameList]);
            exit;
        }else {

            $supplierList = DB::table('supplier')->select('supp_code', 'supp_name')->where('supp_api_request','1')->orderBy('supp_name')->get();


            $supplierViewList = Http::withHeaders(['accept' => 'application/json', 'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'])->get('https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/supplierProvider/Micro_Marketing_Australia/supplierRequest')
                ->json();
            // dd("djhdjsdkljflsdfsdfsdfsf");
            // dd($supplierViewList);exit;
                 //dd($supplierViewList[0]["supplier"]);
            $returnMessage = "";
            for ($as = 0;$as < count($supplierViewList);$as++)
            {
                //dd($supplierViewList[$as]["supplier"]);

                $supplierList1 = DB::table('supplier')->select('supp_code', 'supp_name')
                    ->where('supp_code', '=', $supplierViewList[$as]["supplier"])->where('supp_api_request','1')->get();



                $supplierList2 = json_decode(json_encode($supplierList1) , true);

                // dd($supplierViewList[$as]["supplier"]);

                if (!empty($supplierList2[0]["supp_code"]))
                {

                    $MaxId = DB::table('api_access_log')->where('aal_supplier', $supplierList2[0]["supp_code"])->max('aal_file_sequence_no');

                     if(empty($MaxId))
                        {
                            $MaxId = 1;
                        }


                       // $MaxId = 1;

                    $conCatURL = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/supplierProductProvider/'.$supplierList2[0]["supp_code"].'/'.$MaxId.'/Micro_Marketing_Australia/Manual_Multiple';

                    $productList = Http::withHeaders(['accept' => 'application/json', 'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'])->get($conCatURL)->json();

                    // print_r($productList);echo "<br><br><br>";continue;

                    if(empty($productList))
                    {
                        $returnMessage .= "<div>Supplier : ".$supplierList2[0]["supp_code"].". Record Imported: Product does not found </div>";
                        continue;
                    }

                    if(!empty($productList["Message"]))
                    {
                        $returnMessage .= "<div>Supplier : ".$supplierList2[0]["supp_code"].". Record Imported: ".$productList["Message"]."</div>";
                        continue;
                    }


                    $product_code = product::where('prod_supplier_code',$supplierList2[0]["supp_code"])->get();

                    foreach ($product_code as $proCode) {
                        // feature product backup
                            DB::table('feature_product_list')->insert([
                                'fpl_sup_code' => $supplierList2[0]["supp_code"],
                                'fpl_pro_code' => $proCode->prod_product_code,
                                'fpl_flag' => $proCode->prod_new_arrival,
                                'fpl_display_flag' => $proCode->prod_flag
                            ]);
                        // delete backup data
                            DB::table('category_and_products_backup')->where('catpro_prod_code','=',$proCode->prod_product_code)->delete();
                            DB::table('product_line_backup')->where('prol_product_code','=',$proCode->prod_product_code)->delete();
                            DB::table('quantity_break_backup')->where('quab_product_code','=',$proCode->prod_product_code)->delete();
                        // getting the backup start
                            $prod_product_code = $proCode->prod_product_code;
                            DB::statement("INSERT INTO `category_and_products_backup` SELECT * FROM `category_and_products` WHERE `catpro_prod_code` = '$prod_product_code'");
                            DB::statement("INSERT INTO `product_line_backup` SELECT * FROM `product_line` WHERE `prol_product_code` = '$prod_product_code'");
                            DB::statement("INSERT INTO `quantity_break_backup` SELECT * FROM `quantity_break` WHERE `quab_product_code` = '$prod_product_code'");
                        // geting the backup end
                        // deleting record start
                            DB::table('category_and_products')->where('catpro_prod_code','=',$proCode->prod_product_code)->delete();
                            DB::table('product_line')->where('prol_product_code','=',$proCode->prod_product_code)->delete();
                            DB::table('quantity_break')->where('quab_product_code','=',$proCode->prod_product_code)->delete();
                    }
                    DB::table('product_backup')->where('prod_supplier_code','=',$supplierList2[0]["supp_code"])->delete();
                    try {
                    DB::statement("INSERT INTO `product_backup` SELECT * FROM `product` WHERE `prod_supplier_code` = '{$supplierList2[0]["supp_code"]}'"); // backup
                    } catch(QueryException $ex){
                        DB::table('api_access_log')->insert(array(
                            'aal_file_sequence_no'=>$productList["file_sq_id"],
                            'aal_supplier' => $supplierList2[0]["supp_code"],
                            'aal_process' => "Backup Failier",
                            'aal_type' => 'Cron Upload',
                            'aal_status' => "Failed",
                        ));
                /***** 
                     * 
                     * ithula duplicate issue wanda athukku karanam product backup table la yekanawe veroru supplier product seo title ore mathika irukathutha karanam
                     * 
                     */
                        $failierUpdateForCS = "BackupFailed";
                        $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/SuccesBackupFailed';
                        $finalResponse = Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
                        
                    }
                    DB::table('product')->where('prod_supplier_code','=',$supplierList2[0]["supp_code"])->delete(); // delete


                    $count = 1;
                    $totCount = (count($productList) - 1);
                    $fileSequenceId = $productList["file_sq_id"];
                    for ($row = 0;$row < $productList["records"];$row++)
                    // for ($row = 0;$row < 100;$row++)
                    {

                    if (!empty($productList[$row])) {

                        /*------  Begin explode & check one or more sub categories assigned ------*/

                        if(!empty($productList[$row]["Sub_Catergory"]))
                            $subCateName = explode(',',$productList[$row]["Sub_Catergory"]);

                        /*------  END explode & check one or more sub categories assigned ------*/


                        /*------  Getting supplier code ------*/
                        $supplier = supplier::where('supp_code',$productList[$row]["supplier"])->first();

                        /*------  Getting print type available or not ------*/
                        $printed = printed_type::where('printed_type',$productList[$row]["printtype"])->first();

                        /*------  Checking product code is already available or not ------*/
                        $samPro =  product::where('prod_product_code',$productList[$row]["Item"])->first();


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
                                        'printed_type' => $productList[$row]["printtype"],
                                    ));
                                } catch(QueryException $ex){
                                        //   dd($ex->getMessage());
                                        $myError = $ex->getMessage();
                                          DB::table('api_update_log')->insert(array(
                                            'supplier' => $supplierList2[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Manual All Supplier Update',
                                            'error' => $ex->getMessage(),
                                        ));

                                        $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                        'supp_code' => $productList[$row]["supplier"],
                                        'supp_name' => $productList[$row]["supplier"],
                                    ));
                                } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual All Supplier Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                            'catpro_prod_code' => $productList[$row]["Item"],
                                            'catpro_main_cat_id' => $topCate,
                                            'catpro_sub_cat_one' => $subCateOne,
                                            'catpro_sub_cat_two' => $subCateTwo,
                                        ));
                                    } catch(QueryException $ex){
                                        //   dd($ex->getMessage());
                                        $myError = $ex->getMessage();
                                          DB::table('api_update_log')->insert(array(
                                            'supplier' => $supplierList2[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Manual All Supplier Update',
                                            'error' => $ex->getMessage(),
                                        ));

                                        $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                                'pro_code' => $productList[$row]["Item"],
                                                'type' => 'Manual All Supplier Update',
                                                'error' => $ex->getMessage(),
                                            ));

                                            $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                                    'suco_image'=> $productList[$row]["supplier"].'/'.$productList[$row]["Item"],
                                                ));
                                            } catch(QueryException $ex){
                                                //   dd($ex->getMessage());
                                                $myError = $ex->getMessage();
                                                  DB::table('api_update_log')->insert(array(
                                                    'supplier' => $supplierList2[0]["supp_code"],
                                                    'pro_code' => $productList[$row]["Item"],
                                                    'type' => 'Manual All Supplier Update',
                                                    'error' => $ex->getMessage(),
                                                ));

                                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                                'pro_code' => $productList[$row]["Item"],
                                                'type' => 'Manual All Supplier Update',
                                                'error' => $ex->getMessage(),
                                            ));

                                            $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
                                        }
                                    }

                                    if(!empty($SubCoteTwoId))
                                    {
                                        $subCateTwo = $SubCoteTwoId;
                                    }

                            //     //     /*------  Begin Category and Product assigning query ------*/
                                    try {
                                        DB::table('category_and_products')->insert(array(
                                            'catpro_prod_code' => $productList[$row]["Item"],
                                            'catpro_main_cat_id' => $topCatID,
                                            'catpro_sub_cat_one' => $SubCoteOneId,
                                            'catpro_sub_cat_two' => $subCateTwo,
                                        ));
                                    } catch(QueryException $ex){
                                        //   dd($ex->getMessage());
                                        $myError = $ex->getMessage();
                                          DB::table('api_update_log')->insert(array(
                                            'supplier' => $supplierList2[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Manual All Supplier Update',
                                            'error' => $ex->getMessage(),
                                        ));

                                        $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
                                    }
                            //         /*------  End Category and Product assigning query ------*/
                                 }
                            //     /*------  END checking top level category available for related sub category ------*/
                             }
                            /*------  End Top category ID pick up according to Sub Category ------*/


                            /*------  Begin Quantity Break assigning query ------*/
                            $qtyIndexCount = 8;
                            $priIndexCount = 8;
                            unset($insertQty);
                            for($q=1;$q<=8;$q++)
                            {
                                $insertQty[] = array(
                                    'quab_product_code' => $productList[$row]["Item"],
                                    'quab_supplier_code' => $productList[$row]["supplier"],
                                    'quab_quantity_break_level'=> $q,
                                    'quab_printed' =>  $productList[$row]["Isprinted1"],
                                    'quab_quantity' => $productList[$row]["Q".$q],
                                    'quab_price' => $productList[$row]["P".$q],
                                );
                                // $qtyIndexCount+=2;
                                // $priIndexCount+=2;
                            }
                            /*------  End Quantity Break assigning query ------*/

                            /*------  Begin Product Line assigning query ------*/
                            unset($insert_prol);
                            $insert_prol[] = array(
                                'prol_product_code' => $productList[$row]["Item"],
                                'prol_printed' => $productList[$row]["Isprinted1"],
                                'prol_color' => $productList[$row]["Item_Colour"],
                            );
                            /*------  End Product Line assigning query ------*/

                            /*------  Begin Product assigning query ------*/

                            $supplierCode = $productList[$row]["supplier"];

                            $thumImagePath = "product_images/thum_images/$supplierCode/".$productList[$row]["image"];
                            $largeImagePath = "product_images/large_images/$supplierCode/".$productList[$row]["img2"];

                            // product reference code check start
                            // $referenceCode = $this->checkreferencecodedup($this->randomcodegenerator(8));
                            $refPRoCode = preg_replace('/[^A-Za-z0-9]/', '', $productList[$row]["Item"]);
                            $referenceCode = $this->generateReferenceCode($refPRoCode);
                            
                            // dd($productList[$row]["Item"]);
                            
                            unset($insert_data);
                            $insert_data[] = array(
                                'prod_product_code'         => $productList[$row]["Item"],
                                'prod_supplier_code'        => $productList[$row]["supplier"],
                                'product_name'              => $productList[$row]["Name"],
                                'prod_short_description'    => $productList[$row]["Name"],
                                'prod_long_description'     => $productList[$row]["Long_Description"],
                                'prod_printed'              => $productList[$row]["Isprinted1"],
                                'prod_printed_type'         => $printType,
                                'prod_decoration_type'      => $productList[$row]["printtype"],
                                'prod_image1'               => $thumImagePath,
                                'prod_image2'               => $largeImagePath,
                                'prod_image3'               => $productList[$row]["img3"],
                                'prod_seo_title'            => $productList[$row]["Item"],
                                'pro_ref_code'              => $referenceCode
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual All Supplier Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual All Supplier Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual All Supplier Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Manual All Supplier Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

                                }
                        }

                        /* SEO URL Update Function */

                        $productName = trim($productList[$row]["Name"]);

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
                            product::where('product_name', $productList[$row]["Name"])->where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])
                            ->where('prod_seo_title','=',$productList[$row]["Item"])
                            ->update([
                                    'prod_seo_title' => $proName9,
                                    ]);

                        }catch(QueryException $e)
                            {
                                if($e->errorInfo[1] == 1062)
                                {
                                    $duplicateTitle = DB::table('duplicate_seo_title')
                                                    ->select('duplicate_seo_title.*',DB::raw("MAX(tot_count) as count"))
                                                    ->where('seo_title','=',$proName9)
                                                    ->first();

                                    $totalCount = $duplicateTitle->count;
                                    $finalCount = ($totalCount+1);
                                    
                                    if($totalCount=="" || $totalCount=="null")
                                    {
                                        DB::table('duplicate_seo_title')->insert(array(
                                            'seo_title'=> $proName9,
                                            'supp_code'=> $supplierNameList,
                                            'tot_count' => $finalCount,
                                        ));
                                    }else{
                                        DB::table('duplicate_seo_title')->where('seo_title','=',$proName9)->update([
                                            'tot_count' => $finalCount,
                                        ]);
                                    }
    
                                    $proName10 = $proName9."-".$finalCount;
    
                                    product::where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])->where('prod_seo_title','=',$productList[$row]["Item"])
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
                            'prod_new_arrival' => $feature_product_list_values->fpl_flag,
                            'prod_flag' => $feature_product_list_values->fpl_display_flag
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
                                        'supplier_margin' => $supplier->supp_margin,
                                    ));
                            }
                            
                            
                            DB::table('product as p')->where('prod_supplier_code', '=',$supplierList2[0]["supp_code"])
                                    ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                                    ->update([ 'p.prod_from_price' => DB::raw("`fp`.`price`"),
                                               'p.prod_max_qty' => DB::raw("`fp`.`qty`"),
                                               'p.prod_break_level' => DB::raw("`fp`.`break_level`"),
                                               'p.prod_supp_margin' => DB::raw("`fp`.`supplier_margin`"),
                                            ]);   
                                
                            DB::table('from_price_temp')->delete();

                        } catch(QueryException $ex)
                            {
                                 dd($ex->getMessage());
                                $myError = $ex->getMessage();
                                  DB::table('API_update_log')->insert(array(
                                    'supplier' => $supplierList2[0]["supp_code"],
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Manual All Supplier Update',
                                    'error' => $ex->getMessage(),
                                ));

                                $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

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
                                    'aal_type' => 'Manual All Supplier',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$row,
                                ));

                        }else{
                             DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Manual All Supplier',
                                    'aal_status' => "Failed",
                                ));
                        }

                        if($AccessMini->minicount!="")
                        {

                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Manual All Supplier',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$row,
                                ));

                        }else{
                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Manual All Supplier',
                                    'aal_status' => "Failed",
                                ));
                        }


                         DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$fileSequenceId,
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Data Request",
                                    'aal_type' => 'Manual All Supplier',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$row,
                                ));


                    /* Site Access Log */


                    $returnMessage .= "<div> Supplier : ".$supplierList2[0]["supp_code"].". Record Imported: ".$row."</div>"  ;

                    $errorFeeedBackBrand = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Success'.$failierUpdateForCS;
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => 'Ym5v025PIVjeqyO1um6XRErnwQesiHch'
                                      ])->get($errorFeeedBackBrand)->json();

                }
                else
                {
                    continue;
                }
            }


        }

        return view ('backend.apiCall.requestProduct')->with(['supplierList'=>$supplierList, 'message'=>$returnMessage,'supplier'=>$supplierList2[0]["supp_code"]]);
        exit;
    }


    public function cronErrorReport() {
        $api_update_log_list = DB::table('api_update_log')->orderBy('dateTime','DESC')->get();
        return view ('backend.apiCall.ApiUpdateLog')->with(['api_update_log_list'=>$api_update_log_list]);
    }

    public function ApiAccessLog() {
        $api_access_log_list = DB::table('api_access_log')->orderBy('created_at','DESC')->get();
        return view ('backend.apiCall.ApiAccessLog')->with(['api_access_log_list'=>$api_access_log_list]);
    }

    public function request()
    {
        //return Http::get('http://bransitedata.promowebsites.gwshostingserver.com.au/supplierProvider')->body();
        return "Hello World";
        exit;
    }
    
    function randomcodegenerator($leng = 32){
        $alphabet = "ABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < $leng; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string 1240
    }
    
    function checkreferencecodedup($refCode){
        $refChecker =  DB::table('product')->select(DB::raw('count(*) as refCounter'))
                                        ->where('pro_ref_code', '=', $refCode)->first();
        if($refChecker->refCounter > 0){
            $this->checkreferencecodedup($this->randomcodegenerator(8));
        } else {
            return $refCode;
        }
    }
    
    function generateReferenceCode($text){
        $encrypt_array = array(
            'a'=>'x',
            'b'=>'f',
            'c'=>'y',
            'd'=>'e',
            'e'=>'c',
            'f'=>'p',
            'g'=>'u',
            'h'=>'q',
            'i'=>'j',
            'j'=>'m',
            'k'=>'s',
            'l'=>'d',
            'm'=>'z',
            'n'=>'b',
            'o'=>'r',
            'p'=>'t',
            'q'=>'l',
            'r'=>'h',
            's'=>'v',
            't'=>'w',
            'u'=>'g',
            'v'=>'i',
            'w'=>'k',
            'x'=>'a',
            'y'=>'o',
            'z'=>'n',
            'A'=>'J',
            'B'=>'2',
            'C'=>'Z',
            'D'=>'.',
            'E'=>'0',
            'F'=>'L',
            'G'=>'_',
            'H'=>'6',
            'I'=>'7',
            'J'=>'9',
            'K'=>'Q',
            'L'=>'S',
            'M'=>'Y',
            'N'=>'B',
            'O'=>'W',
            'P'=>'C',
            'Q'=>'D',
            'R'=>'8',
            'S'=>'P',
            'T'=>'4',
            'U'=>'3',
            'V'=>'K',
            'W'=>'G',
            'X'=>'A',
            'Y'=>'H',
            'Z'=>'I',
            '0'=>'N',
            '1'=>'T',
            '2'=>'V',
            '3'=>'M',
            '4'=>'1',
            '5'=>'R',
            '6'=>'-',
            '7'=>'5',
            '8'=>'U',
            '9'=>'F',
            '-'=>'O',
            '_'=>'X',
            '.'=>'E'
            );
            
        $encrypt_text = "";
        for ($x = 0; $x < strlen($text); $x++) {
            $char = $text[$x];
        
            if (isset($encrypt_array[$char])) {
                $encrypt_text .= $encrypt_array[$char];
            } else {
                // skip OR keep original
                $encrypt_text .= ''; // OR $char
            }
        }
        
        $referencecode = sysmaster::where('sysm_def_id','reference_code_first_two_letter')->first();
        return $referencecode->sysm_value.$encrypt_text;
    }
}
