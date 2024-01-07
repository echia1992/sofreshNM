<?php

use App\Http\Controllers\public\BlogCategoryController;
use App\Http\Controllers\public\BlogController;
use App\Http\Controllers\public\CouponController;
use App\Http\Controllers\public\NewsLetterController;
use App\Http\Controllers\public\PublicController;
use App\Http\Controllers\public\store\StoreCategoryController;
use App\Http\Controllers\public\store\StoreController;
use App\Http\Controllers\public\store\StoreProductController;
use Illuminate\Support\Facades\Route;

// Route::prefix('public')->controller(PublicController::class)->group(function () {
//     Route::get('sticker', 'getSticker');
//     Route::get('slider', 'getSlider');

//     Route::prefix('stores')->group(function () {
//         Route::get('', 'getStores');
//         Route::get('{store}', 'getStoreProducts');
//     });

//     Route::prefix('meal_plans')->group(function () {
//         Route::get('', 'getMealPlans')->name('public.meal_plans');
//         Route::get('{meal_plan}', 'getMealPlan');
//     });

//     Route::prefix('products')->group(function () {
//         Route::get('', 'getAllProducts')->name('public.products');
//         Route::get('{product}', 'getAproduct');
//     });

//     Route::prefix('categories')->group(function () {
//         Route::get('', 'categories')->name('public.categories');
//     });

//     Route::prefix('plans')->group(function () {
//         Route::get('', 'getPlan')->name('public.plan');
//         Route::get('{plan}/plan-type', 'getPlanType')->name('public.plan.type');
//     });

//     Route::prefix('free-deliveries')->group(function () {
//         Route::get('', 'getActiveFreeDelivery')->name('free-delivery');
//     });

//     Route::prefix('complains')->group(function () {
//         Route::post('', 'addComplain')->name('add.complain');
//     });

//     Route::get('delivery-point', [PublicController::class, 'getDeliveryPoint']);

//     Route::get('favorite-products', [PublicController::class, 'getFavoriteProducts']);
    
// });

Route::prefix('public')->group(function(){
    Route::controller(PublicController::class)->group(function(){
        Route::get('sticker', 'getSticker');
        Route::get('slider', 'getSlider');
    
        Route::prefix('meal_plans')->group(function () {
            Route::get('', 'getMealPlans')->name('public.meal_plans');
            Route::get('{meal_plan}', 'getMealPlan');
        });
    
        Route::prefix('products')->group(function () {
            Route::get('', 'getAllProducts')->name('public.products');
            Route::get('{product}', 'getAproduct');
        });
    
        Route::prefix('categories')->group(function () {
            Route::get('', 'categories')->name('public.categories');
        });
    
        Route::prefix('plans')->group(function () {
            Route::get('', 'getPlan')->name('public.plan');
            Route::get('{plan}/plan-type', 'getPlanType')->name('public.plan.type');
        });
    
        Route::prefix('free-deliveries')->group(function () {
            Route::get('', 'getActiveFreeDelivery')->name('free-delivery');
        });
    
        Route::prefix('complains')->group(function () {
            Route::post('', 'addComplain')->name('add.complain');
        });
    
        Route::get('delivery-point', [PublicController::class, 'getDeliveryPoint']);
    
        Route::get('favorite-products', [PublicController::class, 'getFavoriteProducts']);
    });

    Route::apiResource('stores', StoreController::class);
    Route::resource('stores.categories', StoreCategoryController::class);
    Route::resource('stores.products', StoreProductController::class);
    Route::apiResource('news-letters', NewsLetterController::class);
    Route::get('coupons', CouponController::class);
    Route::apiResource('blogs', BlogController::class);
    Route::apiResource('blog-categories', BlogCategoryController::class);



});
