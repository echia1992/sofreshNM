<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MealPlanController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ExtraController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {
    // categroies endpoint
    Route::middleware(['role:admin|subadmin'])->group(function(){
        Route::prefix('categories')->controller(CategoryController::class)->group(function(){
            Route::post('', 'createCategory')->name('create.category');
            Route::get('', 'getAllCategories')->name('all.category');
            Route::get('{category}', 'getCategory')->name('category');
            Route::put('{category}', 'updateCategory')->name('update.category');
        });

        Route::prefix('products')->controller(ProductController::class)->group(function(){
            Route::post('', 'createProduct')->name('create.product');
            Route::get('', 'getAllProducts')->name('all.products');
            Route::get('{product}', 'getProduct')->name('product');
            Route::put('{product}', 'updateProduct')->name('update.product');
        });

        Route::prefix('mealplans')->controller(MealPlanController::class)->group(function(){
            Route::get('', 'getAllMealPlans')->name('all.mealplan');
            Route::get('{meal_plan}', 'getMealPlan')->name('get.mealplan');
        });

        Route::prefix('extras')->controller(ExtraController::class)->group(function(){
            Route::post('', 'createExtra')->name('create.extra');
            Route::get('{product}', 'getExtras')->name('all.extra');
        });
    });
});