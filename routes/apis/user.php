<?php

use App\Http\Controllers\User\CartController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::group(['middleware' => ['role:user'], 'prefix' => 'user', 'as' => 'user.'], function(){
        // carts
        Route::prefix('carts')->controller(CartController::class)->group(function(){
            Route::post('', 'addToCart')->name('carts');
            Route::get('', 'getAllCarts')->name('all.carts');
            Route::get('{cart:id}', 'getACart')->name('single.cart');
            Route::patch('{cart:id}/decrement', 'decreaseQuantity')->name('decrease.quantity');
            Route::patch('{cart:id}/increment', 'increaseQuantity')->name('increase.quantity');
            Route::delete('{cart:id}/delete', 'removeCart')->name('remove.cart');
        });

    }); 

}); 