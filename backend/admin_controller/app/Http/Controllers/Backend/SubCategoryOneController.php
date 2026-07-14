<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\sub_category_one;
use App\top_level_category;
use App\category_assign;


class SubCategoryOneController extends Controller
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
        //$arr["subCategoryOne"] = sub_category_one::with('toplevelcate')->get();

       $arr["subCategoryOne"] =  DB::table('top_level_category')
            ->join('category_assign','top_cat_id','=','top_level_category.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->join('category_and_products','subcate.id','=','catpro_sub_cat_one')
            ->join('product','prod_product_code','=','catpro_prod_code')
            ->select('top_cat_id','subcate.id','tolc_name','suco_name','tolc_seo_title','suco_seo_title','suco_image','suco_type','suco_position','prod_supplier_code','prod_image1',DB::raw('count(catpro_prod_code) as count'))
            ->where('tolc_flag','=','1')->where('tolc_position','!=','0')
            ->groupBy('subcate.id')
            ->orderBy('tolc_name','ASC')
            ->get();

        //dd($arr["subCategoryOne"]);

        return view('backend.sub_category_one.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["topLevelCategory"] = top_level_category::all();
        return view('backend.sub_category_one.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, sub_category_one $sub_category_one)
    {
        $seoTitle = str_replace(' ','-',$request->suco_name);

        $sub_category_one->suco_top_cat_id = $request->suco_top_cat_id;
        $sub_category_one->suco_name = $request->suco_name;
        $sub_category_one->suco_type = $request->suco_type;
        $sub_category_one->suco_position = $request->suco_position;
        $sub_category_one->suco_title_tag = $request->suco_title_tag;
        $sub_category_one->suco_h1_tag = $request->suco_h1_tag;
        $sub_category_one->suco_h2_tag = $request->suco_h2_tag;
        $sub_category_one->suco_meta_desci = $request->suco_meta_desci;
        $sub_category_one->suco_meta_key = $request->suco_meta_key;
        $sub_category_one->suco_seo_title = $seoTitle;

        //Before upload checking client selected the banner or not
        if ($request->file('suco_image')!='')
        {
            $imageName = $this->upload($request);

            $data = array(
                'suco_top_cat_id' => $request->suco_top_cat_id,
                'suco_name' => $request->suco_name,
                'suco_type' => $request->suco_type,
                'suco_position' => $request->suco_position,
                'suco_title_tag' => $request->suco_title_tag,
                'suco_h1_tag' => $request->suco_h1_tag,
                'suco_h2_tag' => $request->suco_h2_tag,
                'suco_meta_desci' => $request->suco_meta_desci,
                'suco_meta_key' => $request->suco_meta_key,
                'suco_seo_title' => $seoTitle,
                'suco_image' => $imageName,
            );

        }else
            {
                $data = array(
                    'suco_top_cat_id' => $request->suco_top_cat_id,
                    'suco_name' => $request->suco_name,
                    'suco_type' => $request->suco_type,
                    'suco_position' => $request->suco_position,
                    'suco_title_tag' => $request->suco_title_tag,
                    'suco_h1_tag' => $request->suco_h1_tag,
                    'suco_h2_tag' => $request->suco_h2_tag,
                    'suco_meta_desci' => $request->suco_meta_desci,
                    'suco_meta_key' => $request->suco_meta_key,
                    'suco_seo_title' => $seoTitle,
                );
            }

           $subCate =  DB::table('sub_category_one')->insertGetId($data);

        $data2 = array(
            'top_cat_id' => $request->suco_top_cat_id,
            'sub_cat_one_id' => $subCate,
        );

        category_assign::insert($data2);

        return redirect('SubCategoryOneCont')->with('message','Successfully Created');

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
    public function edit(sub_category_one $SubCategoryOneCont)
    {
        $arr["sub_category_one"] = $SubCategoryOneCont;
        $arr["topLevelCategory"] = top_level_category::all();
        return view('backend.sub_category_one.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, sub_category_one $SubCategoryOneCont)
    {
        $seoTitle = str_replace(' ','-',$request->suco_name);

        $SubCategoryOneCont->suco_top_cat_id = $request->suco_top_cat_id;
        $SubCategoryOneCont->suco_name = $request->suco_name;
        $SubCategoryOneCont->suco_type = $request->suco_type;
        $SubCategoryOneCont->suco_position = $request->suco_position;
        $SubCategoryOneCont->suco_title_tag = $request->suco_title_tag;
        $SubCategoryOneCont->suco_h1_tag = $request->suco_h1_tag;
        $SubCategoryOneCont->suco_h2_tag = $request->suco_h2_tag;
        $SubCategoryOneCont->suco_meta_desci = $request->suco_meta_desci;
        $SubCategoryOneCont->suco_meta_key = $request->suco_meta_key;
        $SubCategoryOneCont->suco_seo_title = $seoTitle;

        //Before upload checking client selected the banner or not
        if ($request->file('suco_image')) {
            $imageName = $this->upload($request);
            $SubCategoryOneCont->suco_image = $imageName;
        }

        $SubCategoryOneCont->save();

        return redirect('SubCategoryOneCont')->with('message','Successfully Updated');

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        sub_category_one::destroy($id);
        return redirect('SubCategoryOneCont')->with('message','Successfully Deleted');

    }

    function upload(request $request)
    {
        $image = $request->file('suco_image');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("subcategoryone"), $new_name);
        return $new_name;
    }
}
