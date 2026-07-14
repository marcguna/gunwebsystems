<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $arr["supplierCount"] = DB::table('supplier')->where('supp_flag','1')->count();
        $arr["productCount"] = DB::table('product')->where('prod_flag','1')->count();
        $arr["TopcategoryCount"] = DB::table('top_level_category')->where('tolc_flag','1')->count();
        $arr["OrdersCount"] = DB::table('enquiry_basket_details')->count();
        return view('admin')->with($arr);
    }
}
