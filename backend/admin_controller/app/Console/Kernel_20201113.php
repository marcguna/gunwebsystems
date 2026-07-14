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
    protected function schedule(Schedule $schedule)
    {
        // $schedule->call(function () {
        //     DB::table('API_update_log')->insert(array(
        //     'supplier' => '0001',
        //     'dateTime' => '5',
        //     'count' => '8',
        //     'error' => '3',
        // ));
        // })->everyMinute();
        $schedule->call(function ()
        {
            $supplierViewList = Http::withHeaders(['accept' => 'application/json', 'Access-Key' => 'tbAtQzwZMHc5EXeZ'])->get('https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/supplierProvider')
                ->json();

            for ($as = 0;$as < count($supplierViewList);$as++)
            {
                $supplierList1 = DB::table('supplier')->select('supp_code', 'supp_name')
                    ->where('supp_code', '=', $supplierViewList[$as]["supplier"])->get();
                    
                $supplierList = json_decode(json_encode($supplierList1) , true);
                
                if (!empty($supplierList[0]["supp_code"]))
                {

                    $conCatURL = 'https://bransitedata.promowebsites.gwshostingserver.com.au/public/api/supplierProductProvider/' . $supplierList[0]["supp_code"] . '/RedFish';

                    $productList = Http::withHeaders(['accept' => 'application/json', 'Access-Key' => 'tbAtQzwZMHc5EXeZ'])->get($conCatURL)->json();

                    $count = 1;
                    for ($row = 0;$row < count($productList);$row++)
                    // for ($row = 0;$row < 10;$row++)
                    {
                        if (!empty($productList[$row]))
                        {
                            
                            DB::table('product')->where('prod_product_code','=',$productList[$row]["Item"])->delete();
                            DB::table('product_line')->where('prol_product_code','=',$productList[$row]["Item"])->delete();
                            DB::table('quantity_break')->where('quab_product_code','=',$productList[$row]["Item"])->delete();
                            DB::table('category_and_products')->where('catpro_prod_code','=',$productList[$row]["Item"])->delete();

                            /*------  Begin explode & check one or more sub categories assigned ------*/

                            if (!empty($productList[$row]["Sub_Catergory"])) $subCateName = explode(',', $productList[$row]["Sub_Catergory"]);

                            /*------  END explode & check one or more sub categories assigned ------*/

                            /*------  Getting supplier code ------*/
                            $supplier = supplier::where('supp_name', $productList[$row]["supplier"])->first();

                            /*------  Getting print type available or not ------*/
                            $printed = printed_type::where('printed_type', $productList[$row]["printtype"])->first();

                            /*------  Checking product code is already available or not ------*/
                            $samPro = product::where('prod_product_code', $productList[$row]["Item"])->first();

                            /*------  Checking before insert product code not in there ------*/
                            if (empty($samPro))
                            {
                                /*------  Begin checking & getting print code ------*/
                                if (!empty($printed))
                                {
                                    if ($printed->id != '')
                                    {
                                        $printType = $printed->id;
                                    }
                                }
                                else
                                {
                                    try { 
                                        $id = DB::table('printed_type')->insertGetId(array(
                                            'printed_type' => $productList[$row]["printtype"],
                                        ));
                                    } catch(QueryException $ex){ 
                                        //   dd($ex->getMessage()); 
                                        $myError = $ex->getMessage();
                                          DB::table('API_update_log')->insert(array(
                                            'supplier' => $supplierList[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Auto Update',
                                            'error' => $ex->getMessage(),
                                        ));
                                    }

                                    if (!empty($id))
                                    {
                                        $printType = $id;
                                    }
                                }
                                /*------  End checking & getting print code ------*/

                                /*------  Begin checking & getting Supplier code ------*/
                                if (!empty($supplier))
                                {
                                    $supplierCode = $supplier->supp_code;
                                }
                                else
                                {
                                    try {
                                        $GetSuppId = DB::table('supplier')->insertGetId(array(
                                            'supp_code' => $productList[$row]["supplier"],
                                            'supp_name' => $productList[$row]["supplier"],
                                        ));
                                    } catch(QueryException $ex){ 
                                      //   dd($ex->getMessage()); 
                                        $myError = $ex->getMessage();
                                          DB::table('API_update_log')->insert(array(
                                            'supplier' => $supplierList[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Auto Update',
                                            'error' => $ex->getMessage(),
                                        ));
                                    }

                                    $seleSuppCode = supplier::where('id', $GetSuppId)->first();

                                    if (!empty($seleSuppCode))
                                    {
                                        $supplierCode = $seleSuppCode->supp_code;
                                    }
                                }
                                /*------  End checking & getting Supplier code ------*/

                                /*------  Begin Top category ID pick up according to Sub Category ------*/
                                foreach ($subCateName as $key => $v)
                                {
                                    // var_dump($v);
                                    $mainCate = DB::table('top_level_category')->select('top_level_category.id as topCate', 'sub_category_one.id as subCateOne', 'sub_category_two.id as subCateTwo')
                                        ->join('sub_category_one', 'sub_category_one.suco_top_cat_id', '=', 'top_level_category.id')
                                        ->join('sub_category_two', 'sub_category_two.suct_sub_cat_one_id', '=', 'sub_category_one.id')
                                        ->where('sub_category_one.suco_name', '=', $v)->first();

                                    /*------  Begin checking top level category available for related sub category ------*/
                                    if (!empty($mainCate))
                                    {
                                        $topCate = $mainCate->topCate;
                                        $subCateOne = $mainCate->subCateOne;
                                        $subCateTwo = $mainCate->subCateTwo;

                                        /*------  Begin Category and Product assigning query ------*/
                                        try {
                                            DB::table('category_and_products')
                                                ->insert(array(
                                                'catpro_prod_code' => $productList[$row]["Item"],
                                                'catpro_main_cat_id' => $topCate,
                                                'catpro_sub_cat_one' => $subCateOne,
                                                'catpro_sub_cat_two' => $subCateTwo,
                                            ));
                                        } catch(QueryException $ex){ 
                                             dd($ex->getMessage()); 
                                            $myError = $ex->getMessage();
                                              DB::table('API_update_log')->insert(array(
                                                'supplier' => $supplierList[0]["supp_code"],
                                                'pro_code' => $productList[$row]["Item"],
                                                'type' => 'Auto Update',
                                                'error' => $ex->getMessage(),
                                            ));
                                        }
                                        //     /*------  End Category and Product assigning query ------*/
                                        
                                    }
                                    else
                                    {

                                        //     //     /*------  If Top Category not found assign to unassigned category ------*/
                                        $topCateName = top_level_category::where('tolc_name', 'Unassigned Categories')->first();

                                        if (!empty($topCateName))
                                        {
                                            $topCatID = $topCateName->id;
                                        }
                                        else
                                        {
                                            try {
                                                $topCatID = DB::table('top_level_category')->insertGetId(array(
                                                    'tolc_name' => 'Unassigned Categories',
                                                    'tolc_flag' => '3',
                                                ));
                                            } catch(QueryException $ex){ 
                                                //   dd($ex->getMessage()); 
                                                $myError = $ex->getMessage();
                                                  DB::table('API_update_log')->insert(array(
                                                    'supplier' => $supplierList[0]["supp_code"],
                                                    'pro_code' => $productList[$row]["Item"],
                                                    'type' => 'Auto Update',
                                                    'error' => $ex->getMessage(),
                                                ));
                                            }
                                        }

                                        //     /*------  If Sub Category One not found assign to Sub Category One Name ------*/
                                        if (!empty($topCatID))
                                        {
                                            $topCate = $topCatID;

                                            $subCat = sub_category_one::where('suco_name', $v)->first();

                                            if (!empty($subCat))
                                            {
                                                $subCateOne = $subCat->id;
                                                $SubCoteOneId = $subCat->id;
                                            }
                                            else
                                            {
                                                try {
                                                    $SubCoteOneId = DB::table('sub_category_one')->insertGetId(array(
                                                        'suco_top_cat_id' => $topCatID,
                                                        'suco_name' => $v,
                                                        'suco_image' => $productList[$row]["supplier"] . '/' . $productList[$row]["Item"],
                                                    ));
                                                } catch(QueryException $ex){ 
                                                  //   dd($ex->getMessage()); 
                                                    $myError = $ex->getMessage();
                                                      DB::table('API_update_log')->insert(array(
                                                        'supplier' => $supplierList[0]["supp_code"],
                                                        'pro_code' => $productList[$row]["Item"],
                                                        'type' => 'Auto Update',
                                                        'error' => $ex->getMessage(),
                                                    ));
                                                }
                                            }
                                        }

                                        //     //     /*------  If Sub Category Two not found assign to Default SubCate Two ------*/
                                        if (!empty($SubCoteOneId))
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
                                                  DB::table('API_update_log')->insert(array(
                                                    'supplier' => $supplierList[0]["supp_code"],
                                                    'pro_code' => $productList[$row]["Item"],
                                                    'type' => 'Auto Update',
                                                    'error' => $ex->getMessage(),
                                                ));
                                            }
                                        }

                                        if (!empty($SubCoteTwoId))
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
                                              DB::table('API_update_log')->insert(array(
                                                'supplier' => $supplierList[0]["supp_code"],
                                                'pro_code' => $productList[$row]["Item"],
                                                'type' => 'Auto Update',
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
                                for ($q = 1;$q <= 8;$q++)
                                {
                                    $insertQty[] = array(
                                        'quab_product_code' => $productList[$row]["Item"],
                                        'quab_printed' => $productList[$row]["Isprinted1"],
                                        'quab_quantity' => $productList[$row]["Q" . $q],
                                        'quab_price' => $productList[$row]["P" . $q],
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

                                $thumImagePath = "product_images/thum_images/$supplierCode/" . $productList[$row]["image"];
                                $largeImagePath = "product_images/large_images/$supplierCode/" . $productList[$row]["img2"];

                                //$seoTitle = str_replace(' ','-',$rowNumber[3]);
                                unset($insert_data);
                                $insert_data[] = array(
                                    'prod_product_code' => $productList[$row]["Item"],
                                    'prod_supplier_code' => $productList[$row]["supplier"],
                                    'product_name' => $productList[$row]["Name"],
                                    'prod_short_description' => $productList[$row]["Name"],
                                    'prod_long_description' => $productList[$row]["Long_Description"],
                                    'prod_printed' => $productList[$row]["Isprinted1"],
                                    'prod_printed_type' => $printType,
                                    'prod_image1' => $thumImagePath,
                                    'prod_image2' => $largeImagePath,
                                    'prod_image3' => $productList[$row]["img3"],
                                    'prod_seo_title' => $productList[$row]["Item"],
                                );

                                /*------  End Product assigning query ------*/

                                /*------  Begin Category Assign assigning query ------*/
                                if ($topCate != '')
                                {
                                    $cateAssign = category_assign::where('top_cat_id', '=', $topCate)->where('sub_cat_one_id', '=', $subCateOne)->first();
                                }
                                else
                                {
                                    $cateAssign = category_assign::where('top_cat_id', '=', $topCatID)->where('sub_cat_one_id', '=', $SubCoteOneId)->first();
                                }

                                if (empty($cateAssign))
                                {
                                    if ($topCate != '')
                                    {
                                        $topCateIds = $topCate;
                                        $subCatIds = $subCateOne;
                                    }
                                    else
                                    {
                                        $topCateIds = $topCatID;
                                        $subCatIds = $SubCoteOneId;
                                    }
                                
                                    try {
                                        DB::table('category_assign')->insert(array(
                                            'top_cat_id' => $topCateIds,
                                            'sub_cat_one_id' => $subCatIds,
                                            'sub_cat_two_id' => '0',
                                        ));
                                    } catch(QueryException $ex){ 
                                      //   dd($ex->getMessage()); 
                                        $myError = $ex->getMessage();
                                          DB::table('API_update_log')->insert(array(
                                            'supplier' => $supplierList[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Auto Update',
                                            'error' => $ex->getMessage(),
                                        ));
                                    }
                                }
                                /*------  End Category Assign assigning query ------*/
                            }

                            if (!empty($insert_data))
                            {
                                try {
                                    DB::table('product')->insertOrIgnore($insert_data);
                                } catch(QueryException $ex){ 
                                      //   dd($ex->getMessage()); 
                                        $myError = $ex->getMessage();
                                          DB::table('API_update_log')->insert(array(
                                            'supplier' => $supplierList[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Auto Update',
                                            'error' => $ex->getMessage(),
                                        ));
                                }
                            }

                            if (!empty($insertQty))
                            {
                                try{
                                    quantity_break::insert($insertQty);
                                } catch(QueryException $ex){ 
                                      //   dd($ex->getMessage()); 
                                        $myError = $ex->getMessage();
                                          DB::table('API_update_log')->insert(array(
                                            'supplier' => $supplierList[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Auto Update',
                                            'error' => $ex->getMessage(),
                                        ));
                                }
                            }

                            if (!empty($insert_prol))
                            {
                                try {
                                    product_line::insert($insert_prol);
                                } catch(QueryException $ex){ 
                                      //   dd($ex->getMessage()); 
                                        $myError = $ex->getMessage();
                                          DB::table('API_update_log')->insert(array(
                                            'supplier' => $supplierList[0]["supp_code"],
                                            'pro_code' => $productList[$row]["Item"],
                                            'type' => 'Auto Update',
                                            'error' => $ex->getMessage(),
                                        ));
                                }
                            }
                            
                        /* SEO URL Update Function */  
                            
                            
                            $productName = trim($productList[$row]["Name"]);

                            $proName = str_replace(' ','-',$productName);
                            $proName = str_replace('--','-',$proName);
                            $proName = str_replace('---','-',$proName);
            
                            
                            try
                            {
                                product::where('product_name', $productList[$row]["Name"])->where('prod_supplier_code', '=', $supplierList[0]["supp_code"])
                                ->where('prod_seo_title','=',$productList[$row]["Item"])
                                ->update([
                                        'prod_seo_title' => $proName,
                                        ]);
            
                            }catch(QueryException $e)
                                {
                                    if($e->errorInfo[1] == 1062)
                                    {
                                            $duplicateTitle = DB::table('duplicate_seo_title')
                                                              ->select(DB::raw('COUNT(seo_title) as count'))
                                                              ->where('seo_title','LIKE',"%$proName%")->first();
            
                                            $totalCount = $duplicateTitle->count;
                                            $finalCount = ($totalCount+1);
            
            
                                                DB::table('duplicate_seo_title')->insert(array(
                                                    'seo_title'=> $proName,
                                                    'count' => $finalCount,
                                                ));
            
                                             $proName = $proName."-".$finalCount;
            
                                            product::where('prod_supplier_code', '=', $request->supplier)->where('prod_seo_title','=',$productList[$row]["Item"])
                                                ->update([
                                                    'prod_seo_title' => $proName,
                                                ]);
                                    } else {
                                        throw $e;
                                    }
                                }
                            
                            /* SEO URL Update Function */  
                            
                            /* Minimum From Price Updating function */
                    
                                $select = quantity_break::where('quab_price','!=','0')->where('quab_product_code', 'LIKE', "%_".$request->supplier)
                                          ->select(array('quab_product_code',DB::raw('MAX(quab_quantity) as maxQty'),DB::raw('MIN(quab_price) as MinPrice')))->groupBy('quab_product_code');
            
                                $bindings = $select->getBindings();
                        
                                $insertQuery = 'INSERT into from_price_temp (pro_code,qty,price) '. $select->toSql();
                        
                                DB::insert($insertQuery, $bindings);
                        
                                DB::table('product as p')
                                    ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                                    ->update([ 'p.prod_from_price' => DB::raw("`fp`.`price`") ]);
                                    
                                   
                        
                            /* Minimum From Price Updating function */
                        }
                    }
                    
                     DB::table('from_price_temp')->delete();
            
                     DB::select('call GetFormatSEOTitleWithSupplier(?)',array($request->supplier));
                    
                }
                else
                {
                    continue;
                }
            }
            DB::table('from_price_temp')->delete(); 
        // })->everyMinute();
        // })->everyFiveMinutes();
        // })->everyFifteenMinutes();
        // })->everyThirtyMinutes();
        // })->hourly();
        // })->everyTwoHours();
        })->daily();
    }
}

