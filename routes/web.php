<?php

use App\Models\Order;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    // $user = App\Models\User::find(1);
    // $order = Order::where('id', 2)->first();

    // return new App\Mail\EmailCustomerNewOrder($user, $order);
    return response()->json([
        "message" => "Sofresh API",
        "...." => now()
    ]);
});
