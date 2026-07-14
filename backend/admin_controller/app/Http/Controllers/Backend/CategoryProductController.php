<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\category_product;
use App\supplier;
use App\product;
use App\top_level_category;
use App\sub_category_one;
use App\sub_category_two;

class CategoryProductController extends Controller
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
    public function index()
    {
        $arr["ProCate"] = DB::table('category_and_products')
                            ->join('top_level_category','top_level_category.id','=','catpro_main_cat_id')
                            ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
                            ->join('sub_category_two','sub_category_two.id','=','catpro_sub_cat_two')
                            ->select('category_and_products.id', 'catpro_prod_code', 'tolc_name', 'suco_name', 'suct_name', 'catpro_order')
                            ->orderBy('catpro_order', 'ASC')
                            ->paginate(50); // Set the number of records per page


        return view('backend.product_category.view')->with($arr);
    }
    
    public function CategoryProductSearch(Request $request)
    {
        $search = $request->input('q');
    
        // Base query for both search and non-search cases
        $query = DB::table('category_and_products')
                    ->LeftJoin('top_level_category', 'top_level_category.id', '=', 'catpro_main_cat_id')
                    ->join('sub_category_one', 'sub_category_one.id', '=', 'catpro_sub_cat_one')
                    ->LeftJoin('sub_category_two', 'sub_category_two.id', '=', 'catpro_sub_cat_two')
                    ->select('category_and_products.id', 'catpro_prod_code', 'tolc_name', 'suco_name', 'suct_name', 'catpro_order')
                    ->orderBy('catpro_order', 'ASC');
    
        // Check if search query is provided
        if (!empty($search)) {
            $query->where(function ($query) use ($search) {
                $query->where('catpro_prod_code', 'like', '%' . $search . '%')
                      ->orWhere('suco_name', 'like', '%' . $search . '%');
            });
        }
    
        // Pagination with appending search query if exists
        $arr["ProCate"] = $query->paginate(50);
        
        if (!empty($search)) {
            $arr["ProCate"]->appends(['q' => $search]);
        }
    
        return view('backend.product_category.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["supplier"] = supplier::all();
        $arr["product"] = product::where('prod_flag', 1)->get();
        $arr["topcate"] = top_level_category::all();
        $arr["subcateone"] = sub_category_one::all();
        $arr["subcatetwo"] = sub_category_two::all();

        return view('backend.product_category.create')->with($arr);
    }
    
    public function getProducts(Request $request)
    {
        $search = trim($request->term ?? '');
    
        $products = product::where('prod_flag', 1)
            ->where(function($q) use ($search) {
                $q->where('product_name', 'LIKE', "%{$search}%")
                  ->orWhere('prod_product_code', 'LIKE', "%{$search}%");
            })
            ->limit(20)
            ->get();
    
        $data = [];
    
        foreach ($products as $pro) {
            $data[] = [
                'id' => $pro->prod_product_code,
                'text' => $pro->product_name
            ];
        }
    
        return response()->json($data);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, category_product $category_product)
    {
        $category_product->catpro_prod_code = $request->catpro_prod_code;
        $category_product->catpro_main_cat_id = $request->catpro_main_cat_id;
        $category_product->catpro_sub_cat_one = $request->catpro_sub_cat_one;
        $category_product->catpro_sub_cat_two = $request->catpro_sub_cat_two;
        $category_product->catpro_order = $request->catpro_order;
        $category_product->save();

        return redirect()->route('CategoryProductCount.create');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        if($request->suppId!='')
        {
            $html = '<option value="">Select Product Code</option>';
            
            $product = product::where('prod_flag', 1)->where('prod_supplier_code',$request->suppId)->get();


            foreach ($product as $product)
            {
                $html .= '<option value="'.$product->prod_product_code.'">'.$product->product_name.'</option>';
            }
        }
        
        if($request->topCate!='')
        {
            $html = '<option value="">Select Sub Category One</option>';

            // $subCatOne = sub_category_one::where('suco_top_cat_id', $request->topCate)->get();
            
            $subCatOne = DB::table('category_assign as ca')
                         ->join('sub_category_one as sco','sco.id','=','ca.sub_cat_one_id')
                         ->select('sco.id as subcateone','suco_name')->where('top_cat_id','=', $request->topCate)->get();


            foreach ($subCatOne as $subCatId)
            {
                $html .= '<option value="'.$subCatId->subcateone.'">'.$subCatId->suco_name.'</option>';
            }
        }


        if($request->subCatOne!='')
        {
            $html = '<option value="">Select Sub Category Two</option>';



            $subCattwo = sub_category_two::where('suct_sub_cat_one_id', $request->subCatOne)->get();
            foreach ($subCattwo as $subCatet)
            {
                $html .= '<option value="'.$subCatet->id.'">'.$subCatet->suct_name.'</option>';
            }
        }


        return response()->json(['html' => $html]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(category_product $CategoryProductCount)
    {
        $arr["supplier"] = supplier::all();
        $arr["SuppCode"] = product::where('prod_flag', 1)->where('prod_product_code',$CategoryProductCount->catpro_prod_code)->select('prod_supplier_code')->first();
        
        $arr["topcate"] = top_level_category::all();
        $arr["subcateone"] = sub_category_one::all();
        $arr["subcatetwo"] = sub_category_two::all();
        $arr["product"] = product::all();
        $arr["proCate"] = $CategoryProductCount;
        return view('backend.product_category.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, category_product $CategoryProductCount)
    {
        $CategoryProductCount->catpro_prod_code = $request->catpro_prod_code;
        $CategoryProductCount->catpro_main_cat_id = $request->catpro_main_cat_id;
        $CategoryProductCount->catpro_sub_cat_one = $request->catpro_sub_cat_one;
        $CategoryProductCount->catpro_sub_cat_two = $request->catpro_sub_cat_two;
        $CategoryProductCount->catpro_order = $request->catpro_order;
        $CategoryProductCount->save();

        return redirect('CategoryProductCount');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        category_product::destroy($id);
        return redirect('CategoryProductCount');
    }
}
