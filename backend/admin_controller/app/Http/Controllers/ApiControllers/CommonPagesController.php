<?php

namespace App\Http\Controllers\ApiControllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

use App\webpage;

class CommonPagesController extends Controller
{

    public function commonpages(Request $request)
    {
        $response = [];

        $response["privacyPolicy"] = webpage::where('webp_page_name', 'Privacy Policy')
            ->where('webp_flag', '1')
            ->first();

        $response["terms"] = webpage::where('webp_page_name', 'Website Terms and Conditions')
            ->where('webp_flag', '1')
            ->first();

        $response["aboutUs"] = webpage::where('webp_page_name', 'About Us')
            ->where('webp_flag', '1')
            ->first();
            
        $response["faqs"] = webpage::where('webp_page_name', 'faq')
            ->where('webp_flag', '1')
            ->first();
            
        $response["Design"] = webpage::where('webp_page_name', 'design')
            ->where('webp_flag', '1')
            ->first();
            
        $response["Print"] = webpage::where('webp_page_name', 'print')
            ->where('webp_flag', '1')
            ->first();
            
        $response["Kitting"] = webpage::where('webp_page_name', 'kitting')
            ->where('webp_flag', '1')
            ->first();
            
        $response["Fulfilment"] = webpage::where('webp_page_name', 'fulfilment')
            ->where('webp_flag', '1')
            ->first();
            
        $response["Storage"] = webpage::where('webp_page_name', 'storage')
            ->where('webp_flag', '1')
            ->first(); 
            
        

        return response()->json($response);
    }

}
