<?php

use App\Http\Controllers\Admin\Store\StoreController;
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
        Route::controller(StoreController::class)->group(function(){
            Route::post('stores', 'createStore')->name('create.store');
            Route::get('stores', 'getAllStores')->name('get.stores');
            Route::get('stores/{slug}', 'getSingleStore')->name('get.store');
        });
    });
});
