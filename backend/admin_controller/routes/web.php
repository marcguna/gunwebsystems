<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::get('/invoice', function () {
    return view('backend.orders.invoice');
});

Auth::routes();

Route::get('/admin', 'HomeController@index')->name('admin');


/*---------------------------------------------------------------------------------*/

// Route::group(['namespace' => 'Frontend'],function (){

//      //Route::permanentRedirect('/main-category', 'CategoryController@showMainCate');
    
//     Route::resource('FrontClient','ClientController');
//     //Route::resource('home','FrontHomeController');

//     Route::get('/','FrontHomeController@showHome')->name('Home');
//     Route::get('/product','ProductListController@showProductList')->name('Products');
//     Route::get('/main-category','CategoryController@showMainCate')->name('MainCategory');
//     Route::get('/blogs','BlogController@BlogContents')->name('BlogContent');
//     Route::get('/blog_detail/{id}','BlogController@blogDetail')->name('BlogDetail');
//     Route::get('/cart','CartController@showCartDetails')->name('Cart');
//     Route::get('/buynow','CartController@showBuyNowCartDetails')->name('BuyNowCart');
//     Route::delete('/cart/{id}','CartController@destroyCart')->name('DeleteCart');

//     Route::get('/category/{id}','CategoryController@showSubCate')->name('Category');
//     Route::get('/product/{mID}/{id}','ProductListController@showProductwithCate')->name('ProductsList');
//     Route::get('/product-detail/{id}/{calcFun?}','ProductListController@showProductDetail')->name('ProductDetail');
//     Route::get('/search_product','ProductListController@searchProduct')->name('SearchProduct');
//     Route::get('/main_search_product','ProductListController@MainsearchProduct')->name('MainSearchProduct');
    
//     Route::get('AdvanceSearch','AdvanceSearchController@AdvanceSearch')->name('AdvanceSearch');
//     Route::get('/advance_search_result','AdvanceSearchController@AdvanceSearchResult')->name('AdvanceSearchResult');
//     Route::get('MainSearchQuery','MainSearchBar@MainSearch')->name('MainSearchQuery');
//     Route::get('getDecoPrice', 'ProductListController@decorationPrice')->name('getDecoPrice');
//     Route::get('getClientDetails', 'CartController@getClient')->name('getClientDetails');
//     Route::post('/cart/enquiryCartDetail','CartController@enquiryCartDetail')->name('SaveEnquiryCart');
//     Route::post('SaveBuyNowCart','CartController@BuyNowCartDetail')->name('SaveBuyNowCart');

//     Route::post('/product-detail/EnquiryBasket','ProductListController@EnquiryBasket')->name('EnquiryBasket');
//     Route::post('/product-detail/BuyNow','ProductListController@BuyNow')->name('BuyNow');
    
//     Route::get('/product-detail','CartController@quickQuoteEmail')->name('QuickQuoteEmail');
//     Route::post('/contactus/contactEmail','EmailController@contactEmail')->name('ContactEmail');
    
//     Route::get('/dashboard','DashboardController@index')->name('Dashboard');
//     Route::post('PasswordChange','DashboardController@PasswordChange')->name('PasswordChange');

//     /* All Pages Content Fetching Common Controller */
    
//     Route::get('/contactus','CommonPageController@contactusPage')->name('ContactUs');
//     Route::get('/404','CommonPageController@errorpages')->name('404');

//     $VirtualPagesLink = DB::table('webpage')->select('webpage.*')->where('webp_link','=','Footer')->orwhere('webp_link','=','Header')->get();
    
//     foreach($VirtualPagesLink as $VPL)
//     {
//         //$lowerCase = strtolower($path);
//         $pages = str_replace(' ', '-', $VPL->webp_page_name);
//         $lowerCase = strtolower($pages);
//         Route::get($lowerCase,'CommonPageController@VirtualPagesFooter')->name($lowerCase);
//     }
    
//     Route::get('getThePrice', 'ProductListController@getThePrice')->name('getThePrice');
//     Route::get('getDecoManualPrice', 'ProductListController@getDecoManualPrice')->name('getDecoManualPrice');
//     Route::get('getMaxCatePrice', 'ProductListController@getMaxCatePrice')->name('getMaxCatePrice');

//     /* All Pages Content Fetching Common Controller */
    
    
//     /* Custom Calculator */
//     Route::get('/calculaterView/{id}/{dId}','ProductListController@show')->name('calculaterView');
//     Route::get('calculaterView/decListShow','ProductListController@decListShow')->name('calculaterView/decListShow');
//     Route::get('calculaterView/decListShowByDecKey','ProductListController@decListShowByDecKey')->name('calculaterView/decListShowByDecKey');
//     Route::get('calculaterView/decMarginForQtyLevel','ProductListController@decMarginForQtyLevel')->name('calculaterView/decMarginForQtyLevel');
//     Route::get('calculaterView/createNewDecoration','ProductListController@createNewDecoration')->name('calculaterView/createNewDecoration');
//     /* Custom Calculator */

//     /* This routes for login, logout  */
//     Route::get('/client_login','ClientLoginController@showLogin')->name('Client_Login');
//     Route::post('/client_login','ClientLoginController@login')->name('Client_Login.submit');
//     Route::post('/client_logout','ClientLoginController@logout')->name('Client_Login.logout');
//     /* This routes for login, logout  */
    
//     /* Client Forgot Password Routes */
//     Route::get('client_auth/forget-password', 'ClientForgotPasswordController@showForgetPasswordForm')->name('forget.password.get');
//     Route::post('client_auth/forget-password', 'ClientForgotPasswordController@submitForgetPasswordForm')->name('forget.password.post'); 
//     Route::get('client_auth/reset-password/{token}', 'ClientForgotPasswordController@showResetPasswordForm')->name('reset.password.get');
//     Route::post('client_auth/reset-password', 'ClientForgotPasswordController@submitResetPasswordForm')->name('reset.password.post');
//     /* Client Forgot Password Routes */

// });

Route::namespace('Backend')->group(function ()
{
    Route::resource('BannerCont','bannerController');
    Route::resource('ClientCont','ClientController');
    Route::resource('ClientLevelCont','ClientLevelController');
    Route::resource('ClientProductPermissionCont','ClientProductPermissionController');
    Route::resource('ContentCont','ContentController');
    Route::resource('TopLevelCategoryCont','TopLevelCategoryController');
    Route::resource('SubCategoryOneCont','SubCategoryOneController');
    Route::resource('SubCategoryTwoCont','SubCategoryTwoController');
    Route::resource('SupplierCont','SupplierController');
    Route::resource('SupplierDeleteCount','SupplierDeleteController');
    Route::resource('WebpageCont','WebpageController');
    Route::resource('DecorationCont','decorationController');
    Route::resource('SubDecorationCont','SubDecorationController');
    Route::resource('DecorationPriceCount','DecorationPriceController');
    Route::resource('ProductCount','ProductController');
    Route::resource('CategoryProductCount','CategoryProductController');
    Route::resource('ProLineCount','ProductLineController');
    Route::resource('QtyBreakCount','QtyBreakController');
    Route::resource('PrintedTypeCount','PrintedTypeController');
    Route::resource('ProBulkUploadCount','BulkUploadController');
    Route::resource('ProBulkImageUploadCount','bulkImageController');
    Route::resource('EnquiryBasketCount','EnquiryBaskerController');
    Route::resource('OrderDetailsCount','OrdersDetailsController');
    Route::resource('SysteMasterCount','SysteMasterController');
    Route::resource('BlogCount','BlogController');
    Route::resource('SupportCount','supportController');
    Route::resource('UserCount','UserController');
    Route::resource('longDescipCount','longDescriptionController');
    Route::resource('DecoBulkUploadCount','DecoBulkUploadController');
    Route::resource('DeveloperNoteCount','DeveloperNoteController');
    Route::resource('AnnouncementCount','AnnouncementController');
    Route::resource('CodeSnippetsCount','CodeSnippetsController');
    Route::resource('SiteSettingsCount','SiteSettingsController');
    
    Route::post('SubDecoImport','DecoBulkUploadController@subDecoImport')->name('SubDecoImport');
    Route::get('GenerateInvoice/{id}', 'OrdersDetailsController@invoice')->name('GenerateInvoice');
    Route::get('DecoBulkExport/DecoBulkExport','DecoBulkUploadController@DecoBulkExport')->name('DecoBulkExport/DecoBulkExport');
    Route::get('SubCategoryTwoCont/show', 'SubCategoryTwoController@show')->name('SubCategoryTwoCont/show');
    Route::get('CategoryProductCount/show', 'CategoryProductController@show')->name('CategoryProductCount/show');
    
    // Route::get('StockCount', 'SupplierDeleteController@index')->name('StockCount');
    // Route::get('StockCount/show', 'SupplierDeleteController@show')->name('StockCount/show');
    
    Route::get('CategoryCleanupView', 'supportController@CategoryCleanupView')->name('CategoryCleanupView');
    Route::get('CategoryCleanup', 'supportController@CategoryCleanup')->name('CategoryCleanup');
    Route::get('PriceRangeSlider', 'supportController@PriceRangeSliderView')->name('PriceRangeSlider');
    Route::get('PriceRangeSliderUpdate', 'supportController@PriceRangeSliderUpdate')->name('PriceRangeSliderUpdate');
    Route::post('WebpageCont/ImageUpload', 'WebpageController@ImageUpload')->name('WebpageCont/ImageUpload');
    Route::post('ProductCount/ImageUpload', 'ProductController@ImageUpload')->name('ProductCount/ImageUpload');
    Route::post('ContentCont/ImageUpload', 'ContentController@ImageUpload')->name('ContentCont/ImageUpload');
    Route::post('BlogCont/ImageUpload', 'BlogController@ImageUpload')->name('BlogCont/ImageUpload');

    Route::get('productSearch','ProductController@productSearch')->name('ProductSearch');
    Route::get('productBuyNow','ProductController@productBuyNow')->name('productBuyNow');
    Route::get('supplierBuyNow','SupplierController@supplierBuyNow')->name('supplierBuyNow');
    Route::get('topCateBuyNow','TopLevelCategoryController@topCateBuyNow')->name('topCateBuyNow');
    Route::get('CategoryProductSearch','CategoryProductController@CategoryProductSearch')->name('CategoryProductSearch');
    Route::get('productHideNow','ProductController@productHideNow')->name('productHideNow');
    
    Route::get('productReferenceCode','ProductController@productReferenceCode_index')->name('productReferenceCode');
    Route::get('productReferenceCodeApply','ProductController@productReferenceCode_apply')->name('productReferenceCodeApply');
    Route::get('productReferenceCodeSearch','ProductController@productReferenceCode_decode')->name('productReferenceCodeSearch');
    
    Route::get('bannerDisplay','bannerController@bannerDisplay')->name('bannerDisplay');

    Route::get('seo_function','SeoController@viewFunction')->name('SEOFunction');
    Route::get('topLevelSeo','SeoController@seoTopCateTitle')->name('TopLevelSeo');
    Route::get('SubOneSeo','SeoController@seoSubOneTitle')->name('SubOneSeo');
    Route::get('SubTwoSeo','SeoController@seoSubTwoTitle')->name('SubTwoSeo');
    Route::post('ProSeo','SeoController@productSeoTitle')->name('ProSeo');
    Route::get('FromatSeo','SeoController@formatproductSeoTitle')->name('FromatSeo');
    
    Route::post('BulkRequest', 'BulkUploadController@index')->name('BulkRequest');

    Route::get('api_request','ApiRequesterController@index')->name('api_request');
    Route::get('requester','ApiRequesterController@request')->name('requester');
    Route::get('returnStatus','ApiRequesterController@getProductDetailsBySupplierCode')->name('returnStatus');
    Route::get('API_update_log_list','ApiRequesterController@cronErrorReport')->name('API_update_log_list');
    Route::get('API_access_log_list','ApiRequesterController@ApiAccessLog')->name('API_access_log_list');
    
    Route::get('view_position','TopLevelCategoryController@viewPosition')->name('view_position');
    Route::get('update_position','TopLevelCategoryController@updatePosition')->name('update_position');
    Route::get('CodeSnippetsCount/edit', 'CodeSnippetsController@edit')->name('CodeSnippetsCount/edit');
    
    Route::get('/get-products', 'CategoryProductController@getProducts')->name('get-products');
    
    Route::get('/clear-cache', function() {
      $exitCode = Artisan::call('cache:clear');
     return redirect('admin');
    });

});


/*---------------------------------------------------------------------------------*/


