<?php

use App\Jobs\AdminEmailForNewOrder;
use App\Mail\EmailAdminNewOrder;
use App\Mail\EmailCustomerNewOrder;
use App\Models\Order;
use App\Models\Plan;
use App\Models\PlanType;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Rap2hpoutre\FastExcel\FastExcel;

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

    $products =  Order::select(["user_id", "delivery_fee", "delivery_type", "total_amount", "order_status"])
        ->with('user:id,name,email')->latest()->get()->map(function($order){
            return [
                "customer_name" => $order->user->name,
                "customer_email" => $order->user->email,
                "delivery_type" => $order->delivery_type,
                "delivery_fee" => $order->delivery_fee,
                "total_amount" => $order->total_amount,
                "order_status" => $order->order_status
            ];
        });

    return (new FastExcel($products))->download("exports.xlsx");
    return response()->json([
        "message" => "Sofresh API",
        "...." => now()
    ]);
});

