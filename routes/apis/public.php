<?php

use App\Http\Controllers\public\PublicController;
use App\Http\Controllers\public\StoreCategoryController;
use App\Http\Controllers\public\StoreController;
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
    Route::apiResource('store-categories', StoreCategoryController::class)->scoped(['store_category' => 'slug']);

});
