<?php

use App\Http\Controllers\public\PublicController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;



Route::prefix('public')->controller(PublicController::class)->group(function(){
    Route::get('sticker', 'getSticker');
    Route::get('slider', 'getSlider');

    Route::prefix('stores')->group(function () {
      Route::get('', 'getStores');
      Route::get('{store}', 'getStore');
    });

    Route::prefix('meal_plans')->group(function () {
      Route::get('', 'getMealPlans')->name('public.meal_plans');
      Route::get('{meal_plan}', 'getMealPlan');
    });

    Route::prefix('products')->group(function () {
      Route::get('', 'getAllProducts')->name('public.products');
      Route::get('{product}', 'getAproduct');
    });



});