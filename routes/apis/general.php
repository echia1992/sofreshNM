<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\MealPlanController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ExtraController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {
    // categroies endpoint
    Route::middleware(['role:admin|subadmin'])->group(function(){
        Route::prefix('categories')->controller(CategoryController::class)->group(function(){
            Route::post('{category?}', 'createCategory')->name('create.category');
            Route::get('', 'getAllCategories')->name('all.category');
            Route::get('{category}', 'getCategory')->name('category');
            Route::put('{category}', 'updateCategory')->name('update.category');
        });

        Route::prefix('products')->controller(ProductController::class)->group(function(){
            Route::post('{product?}', 'createProduct')->name('create.product');
            Route::get('', 'getAllProducts')->name('all.products');
            Route::get('{product}', 'getProduct')->name('product');
            Route::put('{product}', 'updateProduct')->name('update.product');
            Route::get('{product}/extras', 'getProductExtras')->name('product.extras');
        });

        Route::prefix('mealplans')->controller(MealPlanController::class)->group(function(){
            Route::get('', 'getAllMealPlans')->name('all.mealplan');
            Route::get('{meal_plan}', 'getMealPlan')->name('get.mealplan');
        });

        Route::prefix('extras')->controller(ExtraController::class)->group(function(){
            Route::post('', 'createExtra')->name('create.extra');
            Route::get('', 'getAllExtra')->name('all.extra');
            Route::get('{extra}', 'getExtra')->name('one.extra');
            Route::put('{extra}', 'updateExtra')->name('update.extra');
        });

        Route::prefix('users')->controller(OrderController::class)->group(function(){
            Route::put('orders/{check_out}', 'changeOrderStatus')->name('change.order.status');
        });

        Route::prefix('plans')->controller(PlanController::class)->group(function(){
            Route::get('', 'getAllPlans')->name('all.plan');
            Route::get('plan-type', 'getAllPlanType')->name('all.plan.type');
        });

        Route::prefix('dashboard')->controller(DashboardController::class)->group(function(){
            Route::get('orders/count', 'orderCount')->name('order.count');
            Route::get('orders/total', 'totalOrder')->name('order.total');
        });
        
    });
});