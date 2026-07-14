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

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');

Route::resource('bannerCreation','bannerController');
Route::get('/bannerList', 'bannerController@index')->name('bannerList');

Route::get('/clientList', 'ClientController@index')->name('clientList');
Route::get('/clientCreate', 'ClientController@create')->name('clientCreate');

Route::get('/clientLevelList', 'ClientLevelController@index')->name('clientLevelList');
Route::get('/clientLevelCreate', 'ClientLevelController@create')->name('clientLevelCreate');

Route::get('/clientProductPermissionList', 'ClientProductPermissionController@index')->name('clientProductPermissionList');
Route::get('/clientProductPermissionCreate', 'ClientProductPermissionController@create')->name('clientProductPermissionCreate');

Route::get('/contentList', 'ContentController@index')->name('contentList');
Route::get('/contentCreate', 'ContentController@create')->name('contentCreate');

Route::get('/topLevelCategoryList', 'TopLevelCategoryController@index')->name('topLevelCategoryList');
Route::get('/topLevelCategoryCreate', 'TopLevelCategoryController@create')->name('topLevelCategoryCreate');

Route::get('/subCategoryOneList', 'SubCategoryOneController@index')->name('subCategoryOneList');
Route::get('/subCategoryOneCreate', 'SubCategoryOneController@create')->name('subCategoryOneCreate');

Route::get('/subCategoryTwoList', 'SubCategoryTwoController@index')->name('subCategoryTwoList');
Route::get('/subCategoryTwoCreate', 'SubCategoryTwoController@create')->name('subCategoryTwoCreate');

Route::get('/supplierList', 'SupplierController@index')->name('supplierList');
Route::get('/supplierCreate', 'SupplierController@create')->name('supplierCreate');

Route::get('/webpageList', 'WebpageController@index')->name('webpageList');
Route::get('/webpageCreate', 'WebpageController@create')->name('webpageCreate');

