<?php

use App\Http\Controllers\SubAdmin\MealPlanController;
use App\Http\Controllers\SubAdmin\ProductController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::group(['middleware' => ['role:subadmin'], 'prefix' => 'subadmin', 'as' => 'subadmin.'], function(){
        // mealplan endpoint
        Route::prefix('mealplans')->controller(MealPlanController::class)->group(function(){
            Route::get('', 'getStoreMealPlans')->name('mealplans');
            Route::put('{meal_plan}', 'updateMealPlanToStore')->name('update.mealplan');

            // Route::get('{mealPlan}', 'getMealPlan')->name('mealplan');
        });

        Route::prefix('products')->controller(ProductController::class)->group(function(){
            Route::get('', 'getStoreProducts')->name('products');
            Route::put('{product}', 'updateProductToStore')->name('update.product');
            // Route::get('products', 'getAllProducts')->name('all.product');
            // Route::get('products/{product}', 'getProduct')->name('product');
        });

        // Route::controller(StoreController::class)->group(function(){
        //     Route::post('products/{product}', 'updateProductToStore')->name('store.product');
        //     Route::post('mealplans/{mealPlan}', 'updateMealPlanToStore')->name('store.mealplan');
        //     Route::get('products', 'getActiveProductByStore')->name('store.active.product');
        //     Route::get('mealplans', 'getActiveMealPlanByStore')->name('store.active.mealplan');
        // });
    }); 

}); 