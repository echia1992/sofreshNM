<?php

use App\Http\Controllers\SubAdmin\ExtraController;
use App\Http\Controllers\SubAdmin\MealPlanController;
use App\Http\Controllers\SubAdmin\ProductController;
use App\Http\Controllers\SubAdmin\StoreController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::group(['middleware' => ['role:subadmin', 'subadmin.store'], 'prefix' => 'subadmin', 'as' => 'subadmin.'], function(){
        // mealplan endpoint
        Route::prefix('mealplans')->controller(MealPlanController::class)->group(function(){
            Route::get('', 'getStoreMealPlans')->name('mealplans');
            Route::put('{meal_plan}', 'updateMealPlanToStore')->name('update.mealplan');
        });

        Route::prefix('products')->controller(ProductController::class)->group(function(){
            Route::get('', 'getStoreProducts')->name('products');
            Route::put('{product}', 'updateProductToStore')->name('update.product');
        });

        Route::prefix('extras')->controller(ExtraController::class)->group(function(){
            Route::get('', 'getStoreProductExtras')->name('extras');
            Route::put('{extra}', 'updateExtraToStoreProduct')->name('update.products.extra');
        });

        Route::prefix('plans')->controller(MealPlanController::class)->group(function(){
            Route::get('plan-type', 'getStorePlanType')->name('plantypes');
            Route::put('plan-type/{plan_type}', 'updatePlanTypeToStore')->name('update.plantypes');
            Route::post('plan-type/{plan_type}', 'activatePlanTypeToStore')->name('activate.plan-type');
        });

        Route::prefix('users')->controller(StoreController::class)->group(function(){
            Route::get('orders', 'viewOrders')->name('orders');
            Route::get('orders/{order:reference}', 'singleOrder')->name('single.order');
        });

    }); 

}); 