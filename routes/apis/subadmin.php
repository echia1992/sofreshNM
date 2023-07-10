<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\SubAdmin\ExtraController;
use App\Http\Controllers\SubAdmin\PlanController;
use App\Http\Controllers\SubAdmin\ProductController;
use App\Http\Controllers\SubAdmin\StoreController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::group(['middleware' => ['role:subadmin', 'subadmin.store'], 'prefix' => 'subadmin', 'as' => 'subadmin.'], function () {
        Route::prefix('products')->controller(ProductController::class)->group(function () {
            Route::get('', 'getStoreProducts')->name('products');
            Route::put('{product}', 'updateProductToStore')->name('update.product');
        });


        Route::prefix('dashboard')->controller(DashboardController::class)->group(function () {
            Route::get('total-order', 'getStoreCompletedOrderByTime');
        });

        Route::prefix('extras')->controller(ExtraController::class)->group(function () {
            Route::get('', 'getStoreProductExtras')->name('extras');
            Route::put('{extra}', 'updateExtraToStoreProduct')->name('update.products.extra');
        });

        Route::prefix('plan-types')->controller(PlanController::class)->group(function () {
            Route::get('', 'getStorePlanType')->name('plantypes');
            Route::put('{planType}', 'updatePlanTypeToStore')->name('update.plantypes');
            Route::post('{planType}', 'activatePlanTypeToStore')->name('activate.plan-type');
        });

        Route::prefix('users')->controller(StoreController::class)->group(function () {
            Route::get('orders', 'viewOrders')->name('orders');
            Route::get('orders/{order:reference}', 'singleOrder')->name('single.order');
        });
    });
});
