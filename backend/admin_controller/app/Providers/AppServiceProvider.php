<?php

namespace App\Providers;


use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

use App\top_level_category;
use App\cart;

use App\sub_category_one;
use App\product;
use App\category_assign;
use App\CodeSnippets;
use App\sysmaster;
use App\Site_Settings;
use App\User;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        
        DB::listen(function ($query) {
            \Log::info("Query executed: {$query->sql}", $query->bindings);
        });
        
        view()->composer('*',function($view) {
            $view->with('Site_Settings', Site_Settings::where('id','1')->first());
        });

        view()->composer('layouts/mainFronend', function ($view) {

            $cate = DB::table('top_level_category')
                        ->join('category_assign','top_cat_id','=','top_level_category.id')
                        ->join('sub_category_one as subcate','sub_cat_one_id','=','subcate.id')
                        ->select('top_cat_id','sub_cat_one_id as subCateId','tolc_name','suco_name','tolc_seo_title','suco_seo_title')
                        ->where('tolc_flag','=','1')
                        ->orderBy('tolc_position','ASC')->orderBy('tolc_name','ASC')->orderBy('suco_name','ASC')
                        ->get();

            $cart = DB::table('cart')
                    ->select(DB::raw('count(DISTINCT(cart_product_code)) as total'))
                    ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','1')->first();
                    
            $BuyNowTot = DB::table('cart')
                    ->select(DB::raw('count(DISTINCT(cart_product_code)) as total'))
                    ->where('cart_session_id','=',session()->get('custom_session_key_11'))->where('cart_buy_now','=','2')->first();
                    
            $pricerange = DB::table('sysmaster')->where('sysm_val_type','=','price_range')->first();
            $pricerange_Advanced = DB::table('sysmaster')->where('sysm_val_type','=','price_range')->first();
               
                    
            $VirtualPagesFooter = DB::table('webpage')->select('webpage.*')->where('webp_link','=','Footer')->orderBy('webp_page_position','ASC')->get();
            $VirtualPagesHeader = DB::table('webpage')->select('webpage.*')->where('webp_link','=','Header')->orderBy('webp_page_position','ASC')->get();
            
            $AnnouncementBar = DB::table('announcement_bar')->select('announcement_bar.*')->where('announcement_flag','=','1')->first();
            
            $CodeSnippetsHeader = DB::table('code_snippets')->select('code_snippets.*')->where('code_snippets_position','Header')->first();
            $CodeSnippetsFooter = DB::table('code_snippets')->select('code_snippets.*')->where('code_snippets_position','Footer')->first();
            $cookiePopup = sysmaster::where('sysm_def_id','Cookie')->first();
            $users = User::all();
            
            $maxprice = DB::table('category_and_products')
                ->join('sub_category_one','sub_category_one.id','=','catpro_sub_cat_one')
                ->join('product','prod_product_code','=','catpro_prod_code')
                ->join('supplier','supp_code','=','prod_supplier_code')
                ->select(DB::raw('product.prod_from_price * supplier.supp_margin as MaxPrice'))
                ->where('suco_seo_title','=',request('id'))
                ->groupBy('prod_product_code')->orderBy(DB::raw('product.prod_from_price * supplier.supp_margin'),'DESC')->first();
                
            

            $view->with(['cateInfo'=>$cate,'cart'=>$cart,'BuyNowTot'=>$BuyNowTot,'VPFoo'=>$VirtualPagesFooter,'VPHead'=>$VirtualPagesHeader,'AnnouncementBar'=>$AnnouncementBar,
                         'CodeSnippetsHeader'=>$CodeSnippetsHeader,'CodeSnippetsFooter'=>$CodeSnippetsFooter,'pricerange'=>$pricerange,
                         'pricerange_Advanced'=>$pricerange_Advanced,'cookiePopup'=>$cookiePopup,'users'=>$users,'maxprice'=>$maxprice]);
        });
        
        
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
