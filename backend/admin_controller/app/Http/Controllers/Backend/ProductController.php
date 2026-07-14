<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

use App\product;
use App\product_line;
use App\quantity_break;
use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;
use App\supplier;
use App\Decoration;
use App\printed_type;
use App\category_product;
use App\sysmaster;


class ProductController extends Controller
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
        
         $arr["supplier"] = DB::table('supplier')
                              ->join('product','supp_code','=','prod_supplier_code')
                              ->select('prod_supplier_code','supp_code','supp_name')
                              ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();
        
        $arr["subCate"] = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();

        $arr["product"] =   DB::table('category_and_products')
                            ->join('product','prod_product_code','=','catpro_prod_code')
                            ->join('category_assign','sub_cat_one_id','=','catpro_sub_cat_one')
                            ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                           ->select('product.id','prod_supplier_code','prod_product_code','product_name','product.id','prod_sorting','suco_name','prod_flag','prod_buy_now')
                           ->where('prod_flag','=','1')->where('prod_supplier_code','')->groupBy('prod_product_code')->orderBy('product_name','ASC')
                           ->get();

        return view('backend.products.view')->with($arr);
    }

    public function productSearch(Request $request)
    {
        $action = $request->input('action');
        
        if($action === 'search')
        {
            $arr["supplier"] = DB::table('supplier')
                                  ->join('product','supp_code','=','prod_supplier_code')
                                  ->select('prod_supplier_code','supp_code','supp_name')
                                  ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();
                                  
            $arr["subCate"] = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
            
            $searchSupp =  $request->input('supp_range');
            $searchCode =  $request->input('prodCode');
            $searchCate =  $request->input('sub_category');
            
            $proSearch =  DB::table('category_and_products')
                                    ->join('product','prod_product_code','=','catpro_prod_code')
                                    ->join('category_assign','sub_cat_one_id','=','catpro_sub_cat_one')
                                    ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                                   ->select('product.id','prod_supplier_code','prod_product_code','product_name','product.id','prod_sorting','suco_name','prod_buy_now','prod_flag');
                                    
            
            // Apply filter for supplier code if provided
            if(!empty($searchSupp)) {
                $proSearch->where('prod_supplier_code', '=', $searchSupp);
            }
            
            // Apply filter for product name or product code if provided
            if(!empty($searchCode)) {
                $proSearch->where(function($query) use ($searchCode) {
                    $query->where('product_name', 'LIKE', "%$searchCode%")
                          ->orWhere('prod_product_code', 'LIKE', "%$searchCode%")
                          ->orWhere('pro_ref_code', 'LIKE', "%$searchCode%");
                });
            }
            
            if(!empty($searchCate)) {
                $proSearch->where('sub_cat_one_id', '=', $searchCate);
            }
            
            $arr["product"] = $proSearch->groupBy('prod_product_code')
                            ->orderBy('product_name', 'ASC')
                            ->get();
                            
        }elseif($action === 'hide'){
            
            
            $searchSupp = $request->input('supp_range');
            $searchCode = $request->input('prodCode');
            $searchCate = $request->input('sub_category');
            
            if (!empty($searchSupp) && !empty($searchCate)) {
                DB::table('category_and_products')
                    ->join('product', 'prod_product_code', '=', 'catpro_prod_code')
                    ->where('prod_supplier_code', $searchSupp)
                    ->where('catpro_sub_cat_one', $searchCate)
                    ->update(['catpro_flag' => 0]);
            }
            
            $arr["supplier"] = DB::table('supplier')
                                  ->join('product','supp_code','=','prod_supplier_code')
                                  ->select('prod_supplier_code','supp_code','supp_name')
                                  ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();
                                  
            $arr["subCate"] = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
            
            $proSearch =  DB::table('category_and_products')
                                    ->join('product','prod_product_code','=','catpro_prod_code')
                                    ->join('category_assign','sub_cat_one_id','=','catpro_sub_cat_one')
                                    ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                                   ->select('product.id','prod_supplier_code','prod_product_code','product_name','product.id','prod_sorting','suco_name','prod_buy_now','prod_flag');
                                    
            
            // Apply filter for supplier code if provided
            if(!empty($searchSupp)) {
                $proSearch->where('prod_supplier_code', '=', $searchSupp);
            }
            
            // Apply filter for product name or product code if provided
            if(!empty($searchCode)) {
                $proSearch->where(function($query) use ($searchCode) {
                    $query->where('product_name', 'LIKE', "%$searchCode%")
                          ->orWhere('prod_product_code', 'LIKE', "%$searchCode%")
                          ->orWhere('pro_ref_code', 'LIKE', "%$searchCode%");
                });
            }
            
            if(!empty($searchCate)) {
                $proSearch->where('sub_cat_one_id', '=', $searchCate);
            }
            
            $arr["product"] = $proSearch->groupBy('prod_product_code')
                            ->orderBy('product_name', 'ASC')
                            ->get();
            
        }elseif($action === 'show'){
            
            
            $searchSupp = $request->input('supp_range');
            $searchCode = $request->input('prodCode');
            $searchCate = $request->input('sub_category');
            
            if (!empty($searchSupp) && !empty($searchCate)) {
                DB::table('category_and_products')
                    ->join('product', 'prod_product_code', '=', 'catpro_prod_code')
                    ->where('prod_supplier_code', $searchSupp)
                    ->where('catpro_sub_cat_one', $searchCate)
                    ->update(['catpro_flag' => 1]);
            }
            
            $arr["supplier"] = DB::table('supplier')
                                  ->join('product','supp_code','=','prod_supplier_code')
                                  ->select('prod_supplier_code','supp_code','supp_name')
                                  ->where('prod_seo_title','!=','product.id')->groupBy('prod_supplier_code')->get();
                                  
            $arr["subCate"] = sub_category_one::where('suco_flag','1')->orderBy('suco_name')->get();
            
            $proSearch =  DB::table('category_and_products')
                                    ->join('product','prod_product_code','=','catpro_prod_code')
                                    ->join('category_assign','sub_cat_one_id','=','catpro_sub_cat_one')
                                    ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                                   ->select('product.id','prod_supplier_code','prod_product_code','product_name','product.id','prod_sorting','suco_name','prod_buy_now','prod_flag');
                                    
            
            // Apply filter for supplier code if provided
            if(!empty($searchSupp)) {
                $proSearch->where('prod_supplier_code', '=', $searchSupp);
            }
            
            // Apply filter for product name or product code if provided
            if(!empty($searchCode)) {
                $proSearch->where(function($query) use ($searchCode) {
                    $query->where('product_name', 'LIKE', "%$searchCode%")
                          ->orWhere('prod_product_code', 'LIKE', "%$searchCode%")
                          ->orWhere('pro_ref_code', 'LIKE', "%$searchCode%");
                });
            }
            
            if(!empty($searchCate)) {
                $proSearch->where('sub_cat_one_id', '=', $searchCate);
            }
            
            $arr["product"] = $proSearch->groupBy('prod_product_code')
                            ->orderBy('product_name', 'ASC')
                            ->get();
            
        }
            
            
            return view('backend.products.view')->with($arr);
            
    }
    
    
    public function productBuyNow(Request $request)
    {
        //  echo $request->mode;
        //  echo $request->prodCode;
        
        if($request->input('mode')=="true")
        {
            $mode = "1";
        }else{
            $mode = "0";
        }
        
        product::where('prod_product_code',$request->input('prodCode'))->update
                ([
                    'prod_buy_now' => $mode
                ]);
                
                echo $mode;
    }
    
    public function productHideNow(Request $request)
    {
        //  echo $request->mode;
        //  echo $request->prodCode;
        
        if($request->input('mode')=="true")
        {
            $mode = "1";
        }else{
            $mode = "0";
        }
        
        product::where('prod_product_code',$request->input('prodCode'))->update
                ([
                    'prod_flag' => $mode
                ]);
                
                echo $mode;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["supplier"] = supplier::orderBy('supp_name', 'ASC')->get();
        $arr["topcate"] = top_level_category::orderBy('tolc_name', 'ASC')->get();
        $arr["SubCateList"] = sub_category_one::orderBy('suco_name', 'ASC')->get();
        $arr["subcatetwo"] = sub_category_two::all();
        $arr["decoration"] = Decoration::where('deco_is_main_type','1')->groupBy('deco_print_type')->get();
        $arr["printedType"] = printed_type::all();
        
        // $arr["topcate"] = DB::table('top_level_category')
        //                     ->join('category_assign','top_cat_id','=','top_level_category.id')
        //                     ->select('top_level_category.id','tolc_name')
        //                     ->where('tolc_flag','=','1')
        //                     ->orderBy('tolc_name','ASC')->groupBy('tolc_name')
        //                     ->get();
        
        return view('backend.products.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, product $product)
    {
        //$data=$request->all();
        
        // print_r($request->countRow);
        // exit;
        
        // if($request->prol_product_line_code!="null")
        // {
        //     echo $request->countRow;
        //     exit;
        // }else
        // {
        //     echo $request->countRow;
        //     exit;
        // }

        $deco=array();

        if($request->prod_decoration_type!='')
        {
            foreach($request->prod_decoration_type as $decoration)
            {
                $deco[]=$decoration;
            }

            $decoration = implode(",",$deco);
        }else
        {
            $decoration = '';
        }

        //$request->prod_top_category
        //$request->prod_sub_category_one
        //$request->prod_sub_category_two
        
        // Product reference code 
        /*$maxID = DB::table('product')->max('id');
        $supCode = substr($request->prod_supplier_code, 0, 3);
        $referenceCode = "PW".$supCode.$maxID;*/
        $referenceCode = $this->generateReferenceCode($request->prod_product_code);


        $product->prod_top_category   = '0';
        $product->prod_sub_category_one   = '0';
        $product->prod_sub_category_two   = '0';
        $product->prod_supplier_code   = $request->prod_supplier_code;
        $product->prod_product_code   = $request->prod_product_code;
        $product->pro_ref_code   = $referenceCode;
        $product->product_name   = $request->product_name;
        $product->prod_short_description   = $request->prod_short_description;
        $product->prod_long_description   = $request->prod_long_description;
        $product->prod_decoration_type   = $decoration;
        $product->prod_printed   = $request->prod_printed;
        $product->prod_printed_type   = $request->prod_printed_type;
        $product->prod_is_registration_required   = $request->prod_is_registration_required;
        $product->prod_number_of_items_per_unit_price   = $request->prod_number_of_items_per_unit_price;
        $product->prod_number_of_units_per_carton   = $request->prod_number_of_units_per_carton;
        $product->prod_width   = $request->prod_width;
        $product->prod_length   = $request->prod_length;
        $product->prod_depth   = $request->prod_depth;
        $product->prod_carton_weight   = $request->prod_carton_weight;
        $product->prod_sorting   = $request->prod_sorting;
        $product->prod_new_arrival   = $request->prod_new_arrival;
        $product->prod_show_client   = $request->prod_show_client;
        $product->prod_seo_title   = $request->prod_product_code;
        

        if ($request->file('prod_image1'))
        {
            $imageName = $this->thumImage($request);
            $product->prod_image1 = $imageName;
        }

        if ($request->file('prod_image2'))
        {
            $imageName1 = $this->largeImage($request);
            $product->prod_image2 = $imageName1;
        }

        $product->save();
        
        
        foreach($request->suco_id as $keyValue => $subCate)
        {
            $data01=array
            (
                'catpro_prod_code' => $request->prod_product_code,
                'catpro_main_cat_id' => $request->catpro_main_cat_id,
                'catpro_sub_cat_one' => $subCate,
                'catpro_sub_cat_two' => $subCate,
            );
                category_product::insert($data01);
        }


        //print_r($request->countRow);



        $cr=1;
        foreach ($request->countRow as $newCount)
        {
            $cr++;
        }

        
            $totcount = count($request->countRow); // Total number of fields
            for ($i = 0; $i < $totcount; $i++) {
                $Colorimages = array('', '', '');
            
                if ($files = $request->file('Colorimages_' . $i)) {
                    foreach ($files as $key => $file) {
                        $path = public_path() . '/product_images/sub_images/' . $request->prod_supplier_code;
                        File::makeDirectory($path, $mode = 0777, true, true);
            
                        $extension = $file->getClientOriginalExtension();
                        $filename = date('YmdHis') . rand(1, 9999) . '.' . $extension;
                        $file->move(public_path("product_images/sub_images/$request->prod_supplier_code"), $filename);
            
                        $imagePath = "product_images/sub_images/$request->prod_supplier_code/" . $filename;
                        $Colorimages[$key] = $imagePath;
                    }
            
                    $data2 = array(
                        'prol_product_code' => $request->prod_product_code,
                        'prol_product_line_code' => $request->prol_product_line_code[$i] ?? '',
                        'prol_printed' => $request->prod_printed,
                        'prol_color' => $request->prol_color[$i] ?? '',
                        'prol_image1' => $Colorimages[0],
                        'prol_image2' => $Colorimages[1],
                        'prol_image3' => $Colorimages[2],
                    );
            
                    product_line::insert($data2);
                } else {
                    $data2 = array(
                        'prol_product_code' => $request->prod_product_code,
                        'prol_product_line_code' => $request->prol_product_line_code[$i] ?? '',
                        'prol_printed' => $request->prod_printed ?? '',
                        'prol_color' => $request->prol_color[$i] ?? '',
                    );
            
                    product_line::insert($data2);
                }
            }
        


        if(count($request->quab_quantity_break_level)>0)
        {
            foreach ($request->quab_quantity_break_level as $quab=>$v)
            {
                $data3=array
                (
                    'quab_product_code' => $request->prod_product_code,
                    'quab_supplier_code'=> $request->prod_supplier_code,
                    'quab_product_line_code' => '',
                    'quab_quantity_break_level' => $request->quab_quantity_break_level[$quab],
                    'quab_printed' => $request->prod_printed,
                    'quab_quantity' => $request->quab_quantity[$quab],
                    'quab_margin' => $request->quab_margin[$quab],
                    'quab_price' => $request->quab_price[$quab],
                    'quab_sell_price' => $request->quab_sell_price[$quab],
                );
                quantity_break::insert($data3);
                
                
                // $data4=array
                // (
                //     'prod_code' => $request->prod_product_code,
                //     'prod_break_level' => $request->quab_quantity_break_level[$quab],
                //     'prod_margin' => $request->quab_margin[$quab],
                // );
                
                // DB::table('product_margin')->insert($data4);
            }
        }

        return redirect('ProductCount')->with('message','Successfully Created');
        //return redirect()->route('CategoryProductCount.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request,$id)
    {
      if($request->sequnce!="")
        {
             DB::table('product')->where('prod_product_code','=',$id)->update([
                        'prod_sorting' => $request->sequnce,
                      ]);
                       
            return Redirect::back()->with('message','Successfully Sequence Number Updated !');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(product $ProductCount)
    {
        $arr["product"] = $ProductCount;
        $arr["supplier"] = supplier::orderBy('supp_name', 'ASC')->get();
        $arr["topcate"] = top_level_category::orderBy('tolc_name', 'ASC')->get();
        $arr["subcateone"] = sub_category_one::orderBy('suco_name', 'ASC')->get();
        
        $arr["TopCategry"] = DB::table('category_and_products')
                                ->crossJoin('top_level_category')
                                ->select('top_level_category.id as topCatId', 'tolc_name')
                                ->where('category_and_products.catpro_main_cat_id','=',DB::raw('top_level_category.id'))
                                ->where('catpro_prod_code','=',$ProductCount->prod_product_code)
                                ->first();
        
        $arr["Categories"] = DB::table('category_and_products')
                                ->crossJoin('sub_category_one')
                                ->select('sub_category_one.id as subCatId', 'suco_name')
                                ->where('category_and_products.catpro_sub_cat_one','=',DB::raw('sub_category_one.id'))
                                ->where('catpro_prod_code','=',$ProductCount->prod_product_code)
                                ->get();
        
        $arr["subcatetwo"] = sub_category_two::all();
        $arr["MainDecoration"] = Decoration::where('deco_is_main_type','1')->get();
        $arr["printedType"] = printed_type::all();
        $arr["proLine"] = product_line::where('prol_product_code',$ProductCount->prod_product_code)->get();
        $arr["TotRowCount"] = $arr["proLine"]->count();
        $arr["qtyBreak"] = quantity_break::where('quab_product_code',$ProductCount->prod_product_code)->get();
        $arr["qtyTotCount"] = $arr["qtyBreak"]->count();


        return view('backend.products.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, product $ProductCount)
    {
        
        category_product::where('catpro_prod_code','=',$request->prod_product_code)->delete();

        $deco=array();

        if($request->prod_decoration_type!='')
        {
            foreach($request->prod_decoration_type as $decoration)
            {
                $deco[]=$decoration;
            }

            $decoration = implode(",",$deco);
        }else
        {
            $decoration = '';
        }

        if ($request->file('prod_image1'))
        {
            $imageName = $this->thumImage($request);
        }else{
            $imageName = $request->image01;
        }

        if ($request->file('prod_image2'))
        {
            $imageName1 = $this->largeImage($request);
        }else{
            $imageName1 = $request->image02;
        }

        $productCreation = product::where('id',$ProductCount->id)->update([
            'prod_supplier_code' => $request->prod_supplier_code,
            'prod_product_code' => $request->prod_product_code,
            'product_name' => $request->product_name,
            'prod_short_description' => $request->prod_short_description,
            'prod_long_description' => $request->prod_long_description,
            'prod_decoration_type' => $decoration,
            'prod_printed' => $request->prod_printed,
            'prod_printed_type' =>$request->prod_printed_type,
            'prod_is_registration_required' => $request->prod_is_registration_required,
            'prod_number_of_items_per_unit_price' => $request->prod_number_of_items_per_unit_price,
            'prod_number_of_units_per_carton' => $request->prod_number_of_units_per_carton,
            'prod_width' => $request->prod_width,
            'prod_length' => $request->prod_length,
            'prod_depth' => $request->prod_depth,
            'prod_carton_weight' => $request->prod_carton_weight,
            'prod_sorting' => $request->prod_sorting,
            'prod_new_arrival' => $request->prod_new_arrival,
            'prod_show_client' => $request->prod_show_client,
            'prod_image1' => $imageName,
            'prod_image2' => $imageName1,
        ]);
        
        foreach($request->suco_id as $keyValue => $subCate)
        {
            $data01=array
            (
                'catpro_prod_code' => $request->prod_product_code,
                'catpro_main_cat_id' => $request->catpro_main_cat_id,
                'catpro_sub_cat_one' => $subCate,
                'catpro_sub_cat_two' => $subCate,
            );
                category_product::insert($data01);
        }

        $cr=1;
        foreach ($request->countRow1 as $newCount)
        {
            $cr++;
        }

        for($i=0;$i<=$cr;$i++)
        {
            $Colorimages=array('','','');


            if($files=$request->file('Colorimagess_'.$i))
            {
                foreach($files as $key => $file)
                {

                    $path = public_path().'/product_images/sub_images/'.$request->prod_supplier_code;
                    File::makeDirectory($path, $mode = 0777, true, true);

                    $extension = $file->getClientOriginalExtension();
                    $filename = date('YmdHis') . rand(1, 9999) . '.' . $extension;
                    $file->move(public_path("product_images/sub_images/$request->prod_supplier_code"), $filename);

                    $imagePath = "product_images/sub_images/$request->prod_supplier_code".$filename;

                    $Colorimages[$key] = $imagePath;
                }

                $productLine = product_line::where('prol_product_code',$request->old_pro_code)->where('id',$request->proLineId[$i])->update
                ([
                    'prol_product_code' => $request->prod_product_code,
                    'prol_product_line_code' => $request->prol_product_line_code1[$i],
                    'prol_printed' => $request->prod_printed,
                    'prol_color' => $request->prol_color1[$i],
                    'prol_image1' => $Colorimages[0],
                    'prol_image2' => $Colorimages[1],
                    'prol_image3' => $Colorimages[2],
                ]);

            }else{

                if(isset($request->prol_product_line_code1[$i]))
                {
                    product_line::where('prol_product_code',$request->old_pro_code)->update
                    ([
                        'prol_product_code' => $request->prod_product_code,
                        'prol_product_line_code' => $request->prol_product_line_code1[$i],
                        'prol_printed' => $request->prod_printed,
                        'prol_color' => '',
                    ]);
                }else
                {
                    product_line::where('prol_product_code',$request->old_pro_code)->update
                    ([
                        'prol_product_code' => $request->prod_product_code,
                        'prol_product_line_code' => '',
                        'prol_printed' => $request->prod_printed,
                        'prol_color' => '',
                    ]);
                }

            }
        }

        $crr=1;
        foreach ($request->countRow as $newCount)
        {
            $crr++;
        }

        for($a=0;$a<=$cr;$a++)
        {
            $Colorimages=array('','','');


            if($files=$request->file('Colorimages_'.$a))
            {

                foreach($files as $key => $file)
                {
                    //print_r($file);
                    $extension = $file->getClientOriginalExtension();
                    $filename = date('YmdHis') . rand(1, 9999) . '.' . $extension;
                    $file->move(public_path("product_images/sub_images"), $filename);

                    $Colorimages[$key] = $filename;


                }

                $data2=array
                (
                    'prol_product_code' => $request->prod_product_code,
                    'prol_product_line_code' => $request->prol_product_line_code[$a],
                    'prol_printed' => $request->prod_printed,
                    'prol_color' => $request->prol_color[$a],
                    'prol_image1' => $Colorimages[0],
                    'prol_image2' => $Colorimages[1],
                    'prol_image3' => $Colorimages[2],
                );
                //print_r($data2);
                product_line::insert($data2);

            }else{
                if(isset($request->prol_product_line_code[$a])){
                    $data2=array
                    (
                        'prol_product_code' => $request->prod_product_code,
                        'prol_product_line_code' => $request->prol_product_line_code[$a],
                        'prol_printed' => $request->prod_printed,
                        'prol_color' => $request->prol_color[$a],
                    );
                    //print_r($data2);
                    product_line::insert($data2);
                }
            }

        }


            foreach ($request->quab_quantity_break_level1 as $quab1=>$v)
            {
                if(!empty($request->prol_product_line_code1[$quab1]))
                {
                    $proLineCode = $request->prol_product_line_code1[$quab1];
                }else{
                    $proLineCode = "0";
                }

                quantity_break::where('quab_product_code',$request->old_pro_code)->where('id',$request->qtyBreakId[$quab1])->update([
                    'quab_product_code' => $request->prod_product_code,
                    'quab_supplier_code'=> $request->prod_supplier_code,
                    'quab_product_line_code' => $proLineCode,
                    'quab_quantity_break_level' => $request->quab_quantity_break_level1[$quab1],
                    'quab_printed' => $request->prod_printed,
                    'quab_quantity' => $request->quab_quantity1[$quab1],
                    'quab_price' => $request->quab_price1[$quab1],
                ]);
            }


            if(isset($request->quab_quantity_break_level))
            {
                foreach ($request->quab_quantity_break_level as $quab=>$v)
                {
                    if($request->quab_quantity[$quab]!== null)
                    {
                        //dd($request->quab_quantity[$quab]);
                        $data3=array
                        (
                            'quab_product_code' => $request->prod_product_code,
                            'quab_product_line_code' => '',
                            'quab_quantity_break_level' => $request->quab_quantity_break_level[$quab],
                            'quab_printed' => $request->prod_printed,
                            'quab_quantity' => $request->quab_quantity[$quab],
                            'quab_price' => $request->quab_price[$quab],
                        );
                        quantity_break::insert($data3);
                     }
                }
            }



        return redirect('ProductCount');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $product = DB::table('product')->select('prod_product_code')->where('id','=',$id)->first();
        
        DB::table('product')->where('id','=',$id)->delete();
        DB::table('product_line')->where('prol_product_code','=',$product->prod_product_code)->delete();
        DB::table('quantity_break')->where('quab_product_code','=',$product->prod_product_code)->delete();
        DB::table('category_and_products')->where('catpro_prod_code','=',$product->prod_product_code)->delete();
        
        //return redirect('ProductCount')->with('message','Successfully Deleted');
        return Redirect::back()->with('message','Successfully Deleted');
    }

    public function ImageUpload(Request $request)
    {
        $image = $request->file('file');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $path= url('public/pro_long_des_img').'/'.$new_name;
        $image->move(public_path("pro_long_des_img"), $new_name);
        return response()->json(['location' => $path]);
    }

    function thumImage(request $request)
    {
            $suppCode = $request->prod_supplier_code;

             $path = public_path().'/product_images/thum_images/'.$suppCode;
             File::makeDirectory($path, $mode = 0777, true, true);

            $image = $request->file('prod_image1');
            $new_name = rand() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path("product_images/thum_images/$suppCode/"), $new_name);
            $thumimagePath = "product_images/thum_images/$suppCode/".$new_name;
            return $thumimagePath;

    }

    function largeImage(request $request)
    {
        $suppCode = $request->prod_supplier_code;

        $path = public_path().'/product_images/large_images/'.$suppCode;
        File::makeDirectory($path, $mode = 0777, true, true);

            $image1 = $request->file('prod_image2');
            $new_name1 = rand() . '.' . $image1->getClientOriginalExtension();
            $image1->move(public_path("product_images/large_images/$suppCode/"), $new_name1);
            $largeImagePath = "product_images/large_images/$suppCode/".$new_name1;
            return $largeImagePath;
    }
    
    function productReferenceCode_index(request $request){
        
        /* this will update the referene codes
        
        $allproducts = DB::table('product')
            ->select('id')
            ->get();
        foreach($allproducts as $value){
            // dd($value->id);break;
            $referenceCode = $this->checkreferencecodedup($this->randomcodegenerator(8));
            
            $productCreation = product::where('id', $value->id)->update([
                'pro_ref_code' => $referenceCode
            ]);
        } */ 
        
        $result["supplier"] = supplier::orderBy('supp_name', 'ASC')->get();
        $result["result"] = "";
        $result["msg"] = "";
        return view('backend.product_reference_code.pro_refe_code')->with($result);
    }
    
    function productReferenceCode_apply(request $request){
        $rowCount=0;
        if($request->renewRefCodeRange == "allrange"){
            $allproducts = DB::table('product')->select('id', 'prod_product_code')->get();
            foreach($allproducts as $value){
                $referenceCode = $this->generateReferenceCode($value->prod_product_code);
                
                $productCreation = product::where('id', $value->id)->update([
                    'pro_ref_code' => $referenceCode
                ]);
                $rowCount++;
            }
        } else {
            foreach($request->renewRefCodeRange as $value_sup){
                if(!empty($request->orsoControlLimit)){
                    $allproducts = DB::table('product')->select('id', 'prod_product_code')->where('prod_supplier_code', '=', $value_sup)->skip($request->orsoControlLimit)->take(2000)->get();
                } else {
                    $allproducts = DB::table('product')->select('id', 'prod_product_code')->where('prod_supplier_code', '=', $value_sup)->get();
                }
                foreach($allproducts as $value){
                    $referenceCode = $this->generateReferenceCode($value->prod_product_code);
                    
                    try{
                        $productCreation = DB::table('product')->where('id', '=', $value->id)->update([
                            'pro_ref_code' => $referenceCode
                        ]);
                    } catch (QueryException $ex) {
                        $refChecker =  DB::table('product')->select(DB::raw('count(*) as refCounter'))
                                        ->where('pro_ref_code', '=', $referenceCode)->first();
                                        
                        $productCreation = product::where('id', '=', $value->id)->update([
                            'pro_ref_code' => $referenceCode.$refChecker->refCounter
                        ]);               
                    }
                    $rowCount++;
                }
            }
        }
        
        $result["supplier"] = supplier::orderBy('supp_name', 'ASC')->get();
        $result["msg"] = "Updated ".$rowCount." Records";
        return view('backend.product_reference_code.pro_refe_code')->with($result);
    }
    
    function productReferenceCode_decode(request $request){
        $reference_codes = explode(",", $request->referenceCodes);
        foreach($reference_codes as $value){
            $code = DB::table('product')
            ->select('prod_product_code', 'prod_supplier_code', 'product_name', 'prod_image1')
            ->where('pro_ref_code','=', trim($value))
            ->first();
            
            $supName = DB::table('supplier')->select('supp_name')->where('supp_code','=',$code->prod_supplier_code)->first();
            
            $result["result"][$value]["code"] = $code->prod_product_code;
            $result["result"][$value]["supplier"] = $code->prod_supplier_code; 
            $result["result"][$value]["supplierName"] = $supName->supp_name;
            $result["result"][$value]["name"] = $code->product_name;
            $result["result"][$value]["image"] = $code->prod_image1;
        }
        
        $result["supplier"] = supplier::orderBy('supp_name', 'ASC')->get();
        $result["msg"] = "";
        return view('backend.product_reference_code.pro_refe_code')->with($result);
    }
    
    function randomcodegenerator($leng = 32){ // this is first references encode method
        $alphabet = "ABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < $leng; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return "PW".implode($pass); //turn the array into a string 1240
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
        for($x=0; $x<strlen($text); $x++){
            if (array_key_exists($text[$x], $encrypt_array)) {
                $encrypt_text .= $encrypt_array[$text[$x]];
            } else {
                $encrypt_text .= $text[$x];
            }
        }
        
        $referencecode = sysmaster::where('sysm_def_id','reference_code_first_two_letter')->first();
        
        // return "PW".$encrypt_text;
        return $referencecode->sysm_value.$encrypt_text;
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

}
