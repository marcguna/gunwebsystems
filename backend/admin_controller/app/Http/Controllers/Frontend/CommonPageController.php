<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Route;

use App\webpage;

class CommonPageController extends Controller
{
    public function Privacypolicy()
    {
        $arr["contentPage"] = webpage::where('webp_page_name','Privacy Policy')->where('webp_flag','1')->first();
        return view('privacy-policy')->with($arr);
    }

    public function tradeTermsandCondition()
    {
        $arr["contentPage"] = webpage::where('webp_page_name','Terms and Conditions of Trade')->where('webp_flag','1')->first();
        return view('Terms-and-Conditions-Trade')->with($arr);
    }

    public function websiteTermsandCondition()
    {
        $arr["contentPage"] = webpage::where('webp_page_name','Website Terms and Conditions')->where('webp_flag','1')->first();
        return view('Website-Terms-and-Conditions')->with($arr);
    }

    public function shippingpolicy()
    {
        $arr["contentPage"] = webpage::where('webp_page_name','Return & Shipping Policy')->where('webp_flag','1')->first();
        return view('Return-and-Shipping-Policy')->with($arr);
    }

    public function Testimonials()
    {
        $arr["contentPage"] = webpage::where('webp_page_name','Testimonials')->where('webp_flag','1')->first();
        return view('Testimonials')->with($arr);
    }

    public function contactusPage()
    {
        $arr["contactusPage"] = webpage::where('webp_page_name','Contact_Us')->where('webp_flag','1')->first();
        return view('contactus')->with($arr);
    }

    public function FaqPage()
    {
        $arr["faqPage"] = webpage::where('webp_page_name','FAQ')->where('webp_flag','1')->first();
        return view('faq')->with($arr);
    }

    public function AboutUs()
    {
        $arr["AboutUs"] = webpage::where('webp_page_name','About Us')->where('webp_flag','1')->first();
        return view('Aboutus')->with($arr);
    }

    public function errorpages()
    {
        $arr["Internal"] = webpage::where('webp_page_name','404')->where('webp_flag','1')->first();
        return view('404')->with($arr);
    }
    
    public function VirtualPagesFooter()
    {
        $path = Route::getFacadeRoot()->current()->uri();
        
        $lowerCase = strtolower($path);
        
        $path1 = str_replace('-', ' ', $lowerCase);
        
        $arr["VirtualPage"] = webpage::where('webp_page_name',$path1)->where('webp_flag','1')->first();
        return view('common-pages')->with($arr);
        
    }
}
