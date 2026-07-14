<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\sub_category_two;
use App\top_level_category;
use App\sub_category_one;

class SubCategoryTwoController extends Controller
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
        $arr["subCategoryTwo"] = sub_category_two::all();
        return view('backend.sub_category_two.view')->with($arr);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $arr["topcategory"] = top_level_category::all();
        $arr["subcategory"] = sub_category_one::all();
        return view('backend.sub_category_two.create')->with($arr);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request, sub_category_two $sub_category_two)
    {
        $sub_category_two->suct_top_cat_id = $request->suct_top_cat_id;
        $sub_category_two->suct_sub_cat_one_id = $request->suct_sub_cat_one_id;
        $sub_category_two->suct_name = $request->suct_name;
        $sub_category_two->suct_type = $request->suct_type;
        $sub_category_two->suct_position = $request->suct_position;

        //Before upload checking client selected the banner or not
        if ($request->file('suct_image'))
        {
            $imageName = $this->upload($request);
            $sub_category_two->suct_image = $imageName;
        }

        $sub_category_two->save();

        return redirect('SubCategoryTwoCont')->with('message','Successfully Created');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Request $request)
    {
        $html = '<option value="">Select Sub Category One</option>';
        $subCat = sub_category_one::where('suco_top_cat_id', $request->topCate)->get();
        foreach ($subCat as $subCate)
        {
            $html .= '<option value="'.$subCate->id.'">'.$subCate->suco_name.'</option>';
        }


        return response()->json(['html' => $html]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(sub_category_two $SubCategoryTwoCont)
    {
        $arr["sub_category_two"] = $SubCategoryTwoCont;
        $arr["topcategory"] = top_level_category::all();
        $arr["subcategory"] = sub_category_one::all();
        return view('backend.sub_category_two.edit')->with($arr);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, sub_category_two $SubCategoryTwoCont)
    {
        $SubCategoryTwoCont->suct_top_cat_id = $request->suct_top_cat_id;
        $SubCategoryTwoCont->suct_sub_cat_one_id = $request->suct_sub_cat_one_id;
        $SubCategoryTwoCont->suct_name = $request->suct_name;
        $SubCategoryTwoCont->suct_type = $request->suct_type;
        $SubCategoryTwoCont->suct_position = $request->suct_position;

        //Before upload checking client selected the banner or not
        if ($request->file('suct_image')) {
            $imageName = $this->upload($request);
            $SubCategoryTwoCont->suct_image = $imageName;
        }

        $SubCategoryTwoCont->save();

        return redirect('SubCategoryTwoCont')->with('message','Successfully Updated');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        sub_category_two::destroy($id);
        return redirect('SubCategoryTwoCont')->with('message','Successfully Deleted');
    }

    function upload(request $request)
    {

        $image = $request->file('suct_image');
        $new_name = rand() . '.' . $image->getClientOriginalExtension();
        $image->move(public_path("subcategorytwo"), $new_name);
        return $new_name;

    }
}
