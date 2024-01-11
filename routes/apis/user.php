<?php

use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\OrderController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\RegisterController;
use App\Http\Controllers\User\ReviewController;
use App\Http\Controllers\User\WebhookController;
use Illuminate\Support\Facades\Route;

Route::post('sofresh/paystack-webhook', [WebhookController::class, 'paystackWebhook'])->middleware('paystack');
Route::post('sofresh/shiip-webhook', [WebhookController::class, 'shiipWebhook']);

Route::post('register', RegisterController::class)->name('user.register');

Route::post('book', [OrderController::class, 'bookShipment']);

Route::post('user/orders', [OrderController::class, 'addOrder']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::group(['middleware' => ['role:user'], 'prefix' => 'user', 'as' => 'user.'], function () {

        // Profile 
        Route::controller(ProfileController::class)->group(function(){
            Route::get('', 'profile');
            Route::put('update-password', 'updatePassword');

        });
        // carts
        Route::prefix('carts')->controller(CartController::class)->group(function () {
            Route::post('', 'addToCart')->name('carts');
            Route::get('', 'getUserActiveCarts')->name('user.carts');
            Route::get('{cart:id}', 'getACart')->name('single.cart');
            Route::patch('{cart:id}/decrement', 'decreaseQuantity')->name('decrease.quantity');
            Route::patch('{cart:id}/increment', 'increaseQuantity')->name('increase.quantity')->middleware(['check.product.quantity', 'check.mealplan.quantity']);
            Route::delete('{cart:id}/delete', 'removeCart')->name('remove.cart');
            Route::get('product/{cart:id}', 'checkProductQuantityInStore');
            Route::get('meal_plan/{cart:id}', 'checkMealPlanQuantityInStore');
        });
        // Orders
        // Route::prefix('orders')->controller(OrderController::class)->group(function () {
        //     Route::post('', 'addOrder')->name('add.order');
        //     Route::get('', 'userOrders')->name('orders');
        //     Route::get('{order:reference}', 'singleOrder')->name('get.order');
        // });
        Route::apiResource('reviews', ReviewController::class);
    });
});
