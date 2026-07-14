<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\from_price;
use App\quantity_break;
use App\sysmaster;

class supportController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('backend.support_functions.update_price');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
     
    public function store(Request $request)
    {
        $sysSuppMargin = sysmaster::where('sysm_val_type','Margin')->where('sysm_def_id','supplier_margin')->first();
        
        if($sysSuppMargin->sysm_value=="ON")
        {
            // Using DB raw to insert from the select query
            DB::table('from_price_temp')->truncate(); // Make sure to empty the table before inserting new data
            
            DB::table('from_price_temp')->insertUsing(
                ['pro_code', 'supplier', 'break_level', 'qty', 'price', 'supplier_margin'],
                DB::table('quantity_break')
                    ->join('supplier', 'supp_code', '=', 'quab_supplier_code')
                    ->select(
                        'quab_product_code',
                        'quab_supplier_code',
                        DB::raw('MAX(quab_quantity_break_level) as break_level'),
                        DB::raw('MAX(quab_quantity) as qty'),
                        DB::raw('MIN(quab_price) as price'),
                        'supp_margin'
                    )
                    ->where('quab_price', '!=', 0)
                    ->where('quab_quantity', '!=', 0)
                    ->groupBy('quab_product_code', 'quab_supplier_code', 'supp_margin')
            );
        
            // Update the product table using a join
            DB::table('product as p')
                ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                ->update([
                    'p.prod_from_price' => DB::raw('fp.price'),
                    'p.prod_max_qty' => DB::raw('fp.qty'),
                    'p.prod_break_level' => DB::raw('fp.break_level'),
                    'p.prod_supp_margin' => DB::raw('fp.supplier_margin')
                ]);
        
            DB::table('from_price_temp')->truncate(); // Clean up after update
            
        }else{
            
            // Using DB raw to insert from the select query
            DB::table('from_price_temp')->truncate(); // Make sure to empty the table before inserting new data
            
            DB::table('from_price_temp')->insertUsing(
                ['pro_code', 'supplier', 'break_level', 'qty', 'price', 'supplier_margin'],
                DB::table('quantity_break')
                    ->join('supplier', 'supp_code', '=', 'quab_supplier_code')
                    ->select(
                        'quab_product_code',
                        'quab_supplier_code',
                        DB::raw('MAX(quab_quantity_break_level) as break_level'),
                        DB::raw('MAX(quab_quantity) as qty'),
                        DB::raw('MIN(quab_sell_price) as sell_price'),
                        'supp_margin'
                    )
                    ->where('quab_sell_price', '!=', 0)
                    ->where('quab_quantity', '!=', 0)
                    ->groupBy('quab_product_code', 'quab_supplier_code', 'supp_margin')
            );
        
            // Update the product table using a join
            DB::table('product as p')
                ->join('from_price_temp as fp', 'p.prod_product_code', '=', 'fp.pro_code')
                ->update([
                    'p.prod_from_price' => DB::raw('fp.price'),
                    'p.prod_max_qty' => DB::raw('fp.qty'),
                    'p.prod_break_level' => DB::raw('fp.break_level'),
                    'p.prod_supp_margin' => DB::raw('fp.supplier_margin')
                ]);
        
            DB::table('from_price_temp')->truncate(); // Clean up after update
            
        }
        
        return redirect('SupportCount')->with('message', 'Successfully Minimum Price Updated');
        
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
    
    public function CategoryCleanupView()
    {
        
        $subcatelist = DB::table('sub_category_one')->select('id')->where('suco_flag','=','1')->get();
                      
        $id = '0'.','.$subcatelist->implode('id', ', ');
        
        $SubCate = DB::table('category_and_products')
                  ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
                  ->select('sub_category_one.id as subCatId','suco_name')
                  ->whereNotIn('catpro_sub_cat_one',[$id])->groupBy('suco_name')->orderBy('sub_category_one.id','ASC')->get();
                  
        foreach($SubCate as $key=>$SubCateOne)
        {
            DB::table('sub_category_one')->where('id', '=', $SubCateOne->subCatId)->update(['suco_flag' => "3"]);
        }
        
        DB::table('sub_category_one')->where('suco_flag', '=', '1')->update(['suco_flag' => "2"]);
        
        DB::table('sub_category_one')->where('suco_flag', '=', '3')->update(['suco_flag' => "1"]);
        
        $arr["cateList"] = DB::table('sub_category_one')->select('sub_category_one.*')->where('suco_flag','2')->orderBy('id','ASC')->get();
        
        return view('backend.category_cleanup.index')->with($arr);
    }
    
    public function CategoryCleanup()
    {
        DB::table('sub_category_one')->where('suco_flag', '=', '2')->delete();
        
        DB::table('sub_category_one')->where('suco_flag', '=', '3')->update(['suco_flag' => "1"]);
        
        $arr["cateList"] = DB::table('sub_category_one')->select('sub_category_one.*')->where('suco_flag','2')->orderBy('id','ASC')->get();
        return view('backend.category_cleanup.index')->with($arr);
    }
    
    public function PriceRangeSliderView()
    {
        $arr["pricerange"] = DB::table('sysmaster')->where('sysm_val_type','=','price_range')->first();
        
        return view('backend.price_range_slider.index')->with($arr);
    }
    
    public function PriceRangeSliderUpdate(Request $request)
    {
        //echo $request->minimum_price;
        
        DB::table('sysmaster')->where('sysm_val_type','=','price_range')->update
                ([
                    'sysm_def_id' => $request->minimum_price,
                    'sysm_value' => $request->maximum_price,
                ]);
                
        $arr["pricerange"] = DB::table('sysmaster')->where('sysm_val_type','=','price_range')->first();
        
        return view('backend.price_range_slider.index')->with($arr);
    }
}
