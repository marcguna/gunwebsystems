<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ApiControllers\ApiHomeController;
use App\Http\Controllers\ApiControllers\MainSearchBar;
use App\Http\Controllers\ApiControllers\MainCategoryController;
use App\Http\Controllers\ApiControllers\subCategoryController;
use App\Http\Controllers\ApiControllers\ProductListController;
use App\Http\Controllers\ApiControllers\ProductDetailController;
use App\Http\Controllers\ApiControllers\CartController;
use App\Http\Controllers\ApiControllers\ClientLoginController;
use App\Http\Controllers\ApiControllers\CheckoutController;
use App\Http\Controllers\ApiControllers\SearchListController;
use App\Http\Controllers\ApiControllers\CommonPagesController;
use App\Http\Controllers\ApiControllers\EmailController;
use App\Http\Controllers\ApiControllers\BlogController;

/*
|--------------------------------------------------------------------------
| Public Routes (no key needed)
|--------------------------------------------------------------------------
*/
Route::post('/client-login', [ClientLoginController::class, 'login'])->name('Client_Login.submit');
Route::get('/home-data', [ApiHomeController::class, 'getHomeData']);
/*
|--------------------------------------------------------------------------
| Protected Routes (require X-API-KEY header)
|--------------------------------------------------------------------------
*/



Route::middleware(['check.api.key'])->group(function () {
    Route::get('/main-search', [MainSearchBar::class, 'MainSearch']);
    Route::get('/main-category', [MainCategoryController::class, 'showMainCate']);
    Route::get('/sub-category/{id}', [subCategoryController::class, 'showSubCate']);
    Route::get('/products-list/{id}/{mId}', [ProductListController::class, 'showProductwithCate']);
    Route::get('/product-detail/{id}', [ProductDetailController::class, 'productDetail']);
    Route::get('/search-products', [SearchListController::class, 'search']);
    Route::get('/common-pages', [CommonPagesController::class, 'commonpages']);
    Route::post('cart', [CartController::class, 'cart'])->name('cart');
    Route::post('QuickQuote', [CartController::class, 'QuickQuote'])->name('QuickQuote');
    Route::delete('/cart/{id}', [ApiHomeController::class, 'destroy']);
    Route::post('PlaceOrder', [CheckoutController::class, 'PlaceOrder'])->name('PlaceOrder');
    Route::post('/client-logout', [ClientLoginController::class, 'logout']);
    Route::post('/contactus', [EmailController::class, 'contactEmail']);
    Route::post('/subscribe', [EmailController::class, 'subscribe']);
    Route::get('/branding', [BlogController::class, 'BrandingContents']);
    Route::get('/branding/{id}', [BlogController::class, 'BrandingDetail']);
    Route::get('/blog', [BlogController::class, 'BlogContents']);
    Route::get('/blog/{id}', [BlogController::class, 'blogDetail']);
});

/*
|--------------------------------------------------------------------------
| Optional: Admin Session Check (keep web guard)
|--------------------------------------------------------------------------
*/
Route::middleware(['web'])->get('/adminuser/session-check', function () {
    if (Auth::guard('web')->check()) {
        return response()->json([
            'logged_in' => true,
            'user' => Auth::guard('web')->user(),
        ]);
    }
    return response()->json(['logged_in' => false]);
});


Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
