<?php

use App\Http\Controllers\Admin\Category\CategoryController;
use App\Http\Controllers\Product\ProductController;
use App\Http\Controllers\Admin\Store\StoreController;
use App\Http\Controllers\Admin\SubAdmin\SubAdminController;
use App\Http\Controllers\Auth\LoginController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
Route::post('auth/login', LoginController::class)->name('auth.login');


Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::group(['middleware' => ['role:super-admin'], 'prefix' => 'admin', 'as' => 'admin.'], function(){
        // Stores endpoint
        Route::controller(StoreController::class)->group(function(){
            Route::post('stores', 'createStore')->name('create.store');
            Route::get('stores', 'getAllStores')->name('get.stores');
            Route::get('stores/{store}', 'getSingleStore')->name('get.store');
            Route::put('stores/{store}', 'updateStore')->name('update.store');
        });
        // subadminendpoint
        Route::controller(SubAdminController::class)->group(function(){
            Route::post('sub-admins', 'addSubAdmin')->name('create.sub-admin');
            Route::get('sub-admins', 'getAllSubAdmins')->name('get.sub-admins');
            Route::get('sub-admins/{user}', 'getSingleSubAdmin')->name('get.sub-admin');
            Route::put('sub-admins/{user}', 'updateSubAdmin')->name('update.sub-admin');
        });
        // categroies endpoint
        Route::controller(CategoryController::class)->group(function(){
            Route::post('categories', 'createCategory')->name('create.category');
            Route::get('categories', 'getAllCategories')->name('all.category');
            Route::get('categories/{category}', 'getCategory')->name('category');
            Route::put('categories/{category}', 'updateCategory')->name('update.category');
        });

    });

    Route::group(['middleware' => ['role:sub-admin'], 'prefix' => 'admin', 'as' => 'admin.'], function(){
        Route::controller(ProductController::class)->group(function(){
            Route::post('products', 'addProduct')->name('create.product');
            Route::get('products', 'getAllProducts')->name('all.product');
            Route::get('products/{product}', 'getProduct')->name('product');
            Route::delete('products/{product}', 'removeProduct')->name('delete.product');
        });
    }); 
});
