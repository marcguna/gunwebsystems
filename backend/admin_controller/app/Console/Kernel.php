<?php
namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;

use App\category_assign;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\product;
use App\product_line;
use App\quantity_break;
use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;
use App\supplier;
use App\Decoration;
use App\printed_type;
use Illuminate\Support\Facades\File;

use Illuminate\Support\Facades\Http;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
    //
    ];

    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
     
    function generateSeoSlug(string $name): string
    {
        // Convert to lowercase
        $slug = strtolower(trim($name));
    
        // Replace non-alphanumeric with hyphen
        $slug = preg_replace('/[^a-z0-9]+/i', '-', $slug);
    
        // Collapse multiple hyphens
        $slug = preg_replace('/-+/', '-', $slug);
    
        // Trim leading/trailing hyphens
        return trim($slug, '-');
    }
     
    protected function schedule(Schedule $schedule)
    {

        $schedule->call(function ()
        {
            $site_access_key = "Ym5v025PIVjeqyO1um6XRErnwQesiHch";
            $request_site_url = "https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/";
            $failierUpdateForCS = "";
            
            $supplierViewList = Http::withHeaders(['accept' => 'application/json', 'Access-Key' => $site_access_key])->get($request_site_url.'supplierProvider/Micro_Marketing_Australia/supplierRequest')
                ->json();


            $returnMessage = "";
            for ($as = 0;$as < count($supplierViewList);$as++)
            {
                $supplierList1 = DB::table('supplier')->select('supp_code', 'supp_name')
                    ->where('supp_code', '=', $supplierViewList[$as]["supplier"])->get();
                $supplierList2 = json_decode(json_encode($supplierList1) , true);



                if (!empty($supplierList2[0]["supp_code"]))
                {

                    $MaxId = DB::table('api_access_log')->where('aal_supplier', $supplierList2[0]["supp_code"])->max('aal_file_sequence_no');

                     if(empty($MaxId) || $MaxId == null || $MaxId == "")
                        {
                            /************************
                                    we made the maxID to 1 because on the centralized system we are checking this value is not empty or not. 
                                    so when we send 0 (zero) it will take this as a empty value and not updating anything on the centralized system.
                            **********************/
                            $MaxId = 1;
                        }
                    //$MaxId = 1;
                    $conCatURL = $request_site_url.'supplierProductProvider/'.$supplierList2[0]["supp_code"].'/'.$MaxId.'/Micro_Marketing_Australia/Cron';

                    $productList = Http::withHeaders(['accept' => 'application/json', 'Access-Key' => $site_access_key])->get($conCatURL)->json();

                    //dd($productList["file_sq_id"]);

                    if(empty($productList))
                    {
                        // return view('backend.apiCall.requestProduct')->with(['supplierList'=>$supplierList, 'not_found_message'=>'Product does not found!']);
                        // exit;

                        continue;
                    }

                    if(!empty($productList["Message"]))
                    {
                        // return view('backend.apiCall.requestProduct')->with(['supplierList'=>$supplierList, 'not_found_message'=> $productList["Message"]]);
                        // exit;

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
                     ******* ithula duplicate issue wanda athukku karanam product backup table la yekanawe veroru supplier product seo title ore mathika irukathutha karanam
                     * 
                     *****/
                    $failierUpdateForCS = "BackupFailed";
                    $errorFeeedBackBrand = 'https://example.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/SuccesBackupFailed';
                    $finalResponse = Http::withHeaders([
                                    'accept' => 'application/json',
                                    'Access-Key' => $site_access_key
                                  ])->get($errorFeeedBackBrand)->json();
                            
                    }
                    DB::table('product')->where('prod_supplier_code','=',$supplierList2[0]["supp_code"])->delete(); // delete

                    //$conCatURL = 'https://example.com.au/public/api/supplierProductProvider/' . $supplierList2[0]["supp_code"] . '/RedFish';


                    $count = 1;
                    $totCount = (count($productList) - 1);
                    for ($row = 0;$row < $productList["records"];$row++)
                    //for ($row = 0;$row < 10;$row++)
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
                                            'type' => 'Cron Update',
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
                                        'supp_code' => $productList[$row]["supplier"],
                                        'supp_name' => $productList[$row]["supplier"],
                                    ));
                                } catch(QueryException $ex){
                                    //   dd($ex->getMessage());
                                    $myError = $ex->getMessage();
                                      DB::table('api_update_log')->insert(array(
                                        'supplier' => $supplierList2[0]["supp_code"],
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Cron Update',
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
                                            'type' => 'Cron Update',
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
                                                'pro_code' => $productList[$row]["Item"],
                                                'type' => 'Cron Update',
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
                                                    'supplier' => $supplierList2[0]["supp_code"],
                                                    'pro_code' => $productList[$row]["Item"],
                                                    'type' => 'Cron Update',
                                                    'error' => $ex->getMessage(),
                                                ));

                                   
                                            }
                                        }
                                    }

                               /*------  If Sub Category Two not found assign to Default SubCate Two ------*/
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
                                                'type' => 'Cron Update',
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
                                            'type' => 'Cron Update',
                                            'error' => $ex->getMessage(),
                                        ));

                                    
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
                                    'quab_supplier_code' => $supplierList2[0]["supp_code"],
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
                                'pro_ref_code'              => $productList[$row]["Item"]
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
                                        'type' => 'Cron Update',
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Cron Update',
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Cron Update',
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
                                        'pro_code' => $productList[$row]["Item"],
                                        'type' => 'Cron Update',
                                        'error' => $ex->getMessage(),
                                    ));

                                   
                                }
                        }
                        
                        /* SEO URL Update Function */

                        $productName = $productList[$row]["Name"];
                        $productCode = $productList[$row]["Item"];   // Assuming this is the product code
                        $supplierCode = $supplierList2[0]["supp_code"];
                    
                        // Generate slug
                        $slug = $this->generateSeoSlug($productName);
                    
                        try {
                            // Try updating product with base slug
                            Product::where('prod_supplier_code', $supplierCode)
                                ->where('prod_product_code', $productCode)
                                ->update([
                                    'prod_seo_title' => $slug,
                                ]);
                    
                        } catch (QueryException $e) {
                            $error_code = $e->errorInfo[1];
                    
                            // Handle duplicate entry error (1062 = duplicate key)
                            if ($error_code == 1062) {
                                // Find max counter for this slug
                                $duplicateTitle = DB::table('duplicate_seo_title')
                                    ->select(DB::raw('MAX(tot_count) as count'))
                                    ->where('seo_title', '=', $slug)
                                    ->first();
                    
                                $count = $duplicateTitle->count ?? 0;
                                $newCount = $count + 1;
                    
                                // New slug with counter
                                $newSlug = $slug . '-' . $newCount;
                    
                                // Save duplicate info
                                DB::table('duplicate_seo_title')->insert([
                                    'seo_title' => $slug,
                                    'supp_code' => $supplierCode,
                                    'prod_code' => $productCode,
                                    'tot_count' => $newCount,
                                ]);
                    
                                // Update product with unique slug
                                Product::where('prod_supplier_code', $supplierCode)
                                    ->where('prod_product_code', $productCode)
                                    ->update([
                                        'prod_seo_title' => $newSlug,
                                    ]);
                    
                            } else {
                                // Rethrow if it's a different DB error
                                throw $e;
                            }
                        }

                        /* SEO URL Update Function */

                    }

                    }

                    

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
                            
                            
                            DB::table('product as p')->where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])
                                    ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                                    ->update([ 'p.prod_from_price' => DB::raw("`fp`.`price`"),
                                               'p.prod_max_qty' => DB::raw("`fp`.`qty`"),
                                               'p.prod_break_level' => DB::raw("`fp`.`break_level`"),
                                               'p.prod_supp_margin' => DB::raw("`fp`.`supplier_margin`"),
                                            ]);   
                                
                            DB::table('from_price_temp')->delete();
                            

                        } catch(QueryException $ex)
                            {
                                //  dd($ex->getMessage());
                                $myError = $ex->getMessage();
                                  DB::table('api_update_log')->insert(array(
                                    'supplier' => $supplierList2[0]["supp_code"],
                                    'pro_code' => $productList[$row]["Item"],
                                    'type' => 'Cron Update',
                                    'error' => $ex->getMessage(),
                                ));

                                 $errorFeeedBackBrand = 'https://example.com.au/public/api/LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Failed';
                                    Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => $site_access_key
                                      ])->get($errorFeeedBackBrand)->json();
                            }
                            
                            
                    /* Minimum From Price Updating function */
                    
                    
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
                                    'aal_file_sequence_no'=> $productList["file_sq_id"],
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Cron Upload',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$row,
                                ));

                        }else{
                             DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Prodcut SEO Update",
                                    'aal_type' => 'Cron Upload',
                                    'aal_status' => "Failed",
                                ));
                        }

                        if($AccessMini->minicount!="")
                        {

                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Cron Upload',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$row,
                                ));

                        }else{
                            DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Minimum Price Update",
                                    'aal_type' => 'Cron Upload',
                                    'aal_status' => "Failed",
                                ));
                        }


                         DB::table('api_access_log')->insert(array(
                                    'aal_file_sequence_no'=>$productList["file_sq_id"],
                                    'aal_supplier' => $supplierList2[0]["supp_code"],
                                    'aal_process' => "Data Request",
                                    'aal_type' => 'Cron Upload',
                                    'aal_status' => "Success",
                                    'aal_record_count'=>$row,
                                ));


                    /* Site Access Log */
                    
                    $recordcountforCSstatus = DB::table('product')
                                                ->where('prod_supplier_code', '=', $supplierList2[0]["supp_code"])->count();
                    
                    $API_access_log_review = DB::table('api_access_log')->select('aal_process', 'aal_status')
                                            ->where('aal_supplier', '=', $supplierList2[0]["supp_code"])
                                            ->where('aal_file_sequence_no', '=', $productList["file_sq_id"])
                                            ->where('aal_type', '=', 'Cron Upload')
                                            ->get();
                    $function_startus = "";                        
                    foreach($API_access_log_review as $API_access_log_review_key){
                        $function_startus .= $API_access_log_review_key->aal_process.": ".$API_access_log_review_key->aal_status.". ";
                    }

                     $errorFeeedBackBrand = $request_site_url.'LogFeedbackRequest/'.$productList["Last_Inserted_Id"].'/Success'.$failierUpdateForCS."/".$function_startus."/".$recordcountforCSstatus;
                      $finalResponse = Http::withHeaders([
                                        'accept' => 'application/json',
                                        'Access-Key' => $site_access_key
                                      ])->get($errorFeeedBackBrand)->json();
                    
                    if($finalResponse["statusresponse"] == 1){
                        DB::table('api_access_log')
                            ->where('aal_supplier','=', $supplierList2[0]["supp_code"])
                            ->where('aal_file_sequence_no','=', $productList["file_sq_id"])
                            ->update([
                                'cs_status' => 'Success'
                            ]);
                    } else {
                        DB::table('api_access_log')
                            ->where('aal_supplier','=', $supplierList2[0]["supp_code"])
                            ->where('aal_file_sequence_no','=', $productList["file_sq_id"])
                            ->update([
                                'cs_status' => 'Failed'
                            ]);
                    }

                }
                else
                {
                    continue;
                }
            }
 
        // })->everyMinute();
        //   })->everyFiveMinutes();
        // })->everyFifteenMinutes()
        // })->everyThirtyMinutes()
        // })->hourly()
        // })->everyTwoHours()
        //  })->daily()
         })->timezone('Australia/Sydney')->at('00:00');
        // ->onOneServer();
        // ->runInBackground();
    }
    
    
}