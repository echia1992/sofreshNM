<?php

use App\Jobs\AdminEmailForNewOrder;
use App\Mail\EmailAdminNewOrder;
use App\Mail\EmailCustomerNewOrder;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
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

// Route::get('email', function(){
//     $user = User::first();
//     $order = Order::find(8);
//     // return (new EmailCustomerNewOrder($user,  $order));
//     Mail::to('toheebabiodun03@gmail.com')->send(new EmailAdminNewOrder($user, $order));
// });

Route::get('/', function () {
    return response()->json([
        "message" => "Sofresh API",
        "...." => now()
    ]);
});

