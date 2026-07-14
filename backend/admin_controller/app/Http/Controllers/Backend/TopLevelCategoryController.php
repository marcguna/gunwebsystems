<?php

namespace App\Http\Controllers\Backend;

use App\category_product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\sub_category_one;
use App\category_assign;


class TopLevelCategoryController extends Controller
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
        $arr["topLevelCategory"] = DB::table('top_level_category as topCate')
            ->select('topCate.id as topcateId','topCate.tolc_name','topCate.tolc_type','topCate.tolc_position','topCate.tolc_display','topCate.tolc_image','topCate.tolc_buy_now','tolc_title_tag')
            ->groupBy('topCate.id')
            ->orderBy('topCate.tolc_position','ASC')->get();

        return view('backend.top_level_category.view')->with($arr);
    }
    
    public function topCateBuyNow(Request $request)
    {
        // echo $request->mode;
        // echo $request->prodCode;
        
        if($request->input('mode')=="true")
        {
            $mode = "1";
        }else{
            $mode = "0";
        }
        
        top_level_category::where('id',$request->input('topCateId'))->update
                ([
                    'tolc_buy_now' => $mode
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
        $arr["topCount"] = DB::table('top_level_category')->select(DB::raw('count(*) AS count'))->where('tolc_flag','=','1')->first();
        $arr["SubCateList"] = sub_category_one::orderBy('suco_name')->get();
        return view('backend.top_level_category.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, top_level_category $top_level_category)
    {

        $seoTitle = str_replace(' ','-',$request->tolc_name);

        if($request->suco_id=='')
        {
            $top_level_category->tolc_name = $request->tolc_name;
            $top_level_category->tolc_type = $request->tolc_type;
            $top_level_category->tolc_position = $request->tolc_position;
            $top_level_category->tolc_display = $request->tolc_display;
            $top_level_category->tolc_title_tag = $request->tolc_title_tag;
            $top_level_category->tolc_h1_tag = $request->tolc_h1_tag;
            $top_level_category->tolc_h2_tag = $request->tolc_h2_tag;
            $top_level_category->tolc_meta_desci = $request->tolc_meta_desci;
            $top_level_category->tolc_meta_key = $request->tolc_meta_key;
            $top_level_category->tolc_seo_title = $seoTitle;

            //Before upload checking client selected the banner or not
            if ($request->file('tolc_image')) {
                $imageName = $this->upload($request);
                $top_level_category->tolc_image = $imageName;
            }

            $top_level_category->save();
        }else
            {
                if ($request->file('tolc_image')!="")
                {
                    $imageName = $this->upload($request);
                    $data = array(
                        'tolc_name' => $request->tolc_name,
                        'tolc_type' => $request->tolc_type,
                        'tolc_position' => $request->tolc_position,
                        'tolc_display' => $request->tolc_display,
                        'tolc_title_tag' => $request->tolc_title_tag,
                        'tolc_h1_tag' => $request->tolc_h1_tag,
                        'tolc_h2_tag' => $request->tolc_h2_tag,
                        'tolc_meta_desci' => $request->tolc_meta_desci,
                        'tolc_meta_key' => $request->tolc_meta_key,
                        'tolc_seo_title' => $seoTitle,
                        'tolc_image' => $imageName,
                    );
                }else
                    {
                        $data = array(
                            'tolc_name' => $request->tolc_name,
                            'tolc_type' => $request->tolc_type,
                            'tolc_position' => $request->tolc_position,
                            'tolc_display' => $request->tolc_display,
                            'tolc_title_tag' => $request->tolc_title_tag,
                            'tolc_h1_tag' => $request->tolc_h1_tag,
                            'tolc_h2_tag' => $request->tolc_h2_tag,
                            'tolc_meta_desci' => $request->tolc_meta_desci,
                            'tolc_meta_key' => $request->tolc_meta_key,
                            'tolc_seo_title' => $seoTitle,
                        );
                    }

                $topCatID = DB::table('top_level_category')->insertGetId($data);

                foreach ($request->suco_id as $subCate=>$v)
                {
                    $data2[] = array(
                        'top_cat_id' => $topCatID,
                        'sub_cat_one_id'  => $request->suco_id[$subCate],
                    );
                }

                category_assign::insert($data2);
            }


        return redirect('TopLevelCategoryCont')->with('message','Successfully Created');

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
    public function edit(top_level_category $TopLevelCategoryCont)
    {
        //dd($TopLevelCategoryCont->id);
        $arr['top_level_category'] = $TopLevelCategoryCont;

        $arr["assignCate"] = DB::table('category_assign')
                            ->join('sub_category_one','sub_category_one.id','=','sub_cat_one_id')
                            ->select('suco_name','sub_category_one.id as subCateId','top_cat_id')
                            ->where('top_cat_id','=',$TopLevelCategoryCont->id)
                            ->get();

        $arr["subCate"] = sub_category_one::orderBy('suco_name')->get();


        return view('backend.top_level_category.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, top_level_category $TopLevelCategoryCont)
    {
        $seoTitle = str_replace(' ','-',$request->tolc_name);

        $TopLevelCategoryCont->tolc_name = $request->tolc_name;
        $TopLevelCategoryCont->tolc_type = $request->tolc_type;
        $TopLevelCategoryCont->tolc_position = $request->tolc_position;
        $TopLevelCategoryCont->tolc_display = $request->tolc_display;
        $TopLevelCategoryCont->tolc_title_tag = $request->tolc_title_tag;
        $TopLevelCategoryCont->tolc_h1_tag = $request->tolc_h1_tag;
        $TopLevelCategoryCont->tolc_h2_tag = $request->tolc_h2_tag;
        $TopLevelCategoryCont->tolc_meta_desci = $request->tolc_meta_desci;
        $TopLevelCategoryCont->tolc_meta_key = $request->tolc_meta_key;
        $TopLevelCategoryCont->tolc_seo_title = $seoTitle;

        //Before upload checking client selected the banner or not
        if ($request->file('tolc_image')) {
            $imageName = $this->upload($request);
            $TopLevelCategoryCont->tolc_image = $imageName;
        }

        $TopLevelCategoryCont->save();



            foreach ($request->suco_id as $subCate=>$v)
            {
                  category_assign::where('top_cat_id',$TopLevelCategoryCont->id)->delete();

//                category_product::where('catpro_sub_cat_one',$v)->update([
//                    'catpro_main_cat_id' => $TopLevelCategoryCont->id,
//                ]);

                $data2[] = array(
                    'top_cat_id' => $TopLevelCategoryCont->id,
                    'sub_cat_one_id'  => $request->suco_id[$subCate],
                );
            }

            category_assign::insert($data2);


        return redirect('TopLevelCategoryCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        top_level_category::destroy($id);
        return redirect('TopLevelCategoryCont')->with('message','Successfully Deleted');
    }

    function upload(request $request)
    {

        $image = $request->file('tolc_image');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("TopCategory"), $new_name);
        return $new_name;

    }
    
    function viewPosition()
    {
        $arr["topLevelCategory"] = DB::table('top_level_category as topCate')
            ->join('category_assign','top_cat_id','=','topCate.id')
            ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
            ->select('topCate.id as topcateId','topCate.tolc_name','topCate.tolc_type','topCate.tolc_position','topCate.tolc_display','topCate.tolc_image','suco_image','tolc_title_tag')
            ->groupBy('topCate.id')
            ->orderBy('topCate.tolc_position','ASC')->get();

        return view('backend.top_level_category.position')->with($arr);
    }
    
    function updatePosition(request $request)
    {
        foreach($request->position as $key=>$value)
        {
            DB::table('top_level_category')->where('id','=',$request->tcatId[$key])->update([
                        'tolc_position' => $value,
                      ]);
        }
        
        return redirect('view_position')->with('message','Successfully All Category Position are Updated');
    }

}
