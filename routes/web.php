<?php

use App\Jobs\AdminEmailForNewOrder;
use App\Mail\EmailAdminNewOrder;
use App\Mail\EmailCustomerNewOrder;
use App\Models\Order;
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

    $products = Product::select(["name", "image", "price", "is_active"])->latest()->get()->map(function($product){
        return [
            "name" => $product->name,
            "image" => implode(", ", array_values($product->image[0])),
            "price" => $product->price,
            "status" => $product->is_active
        ];
    });

    return (new FastExcel($products))->download("exports.xlsx");
    return response()->json([
        "message" => "Sofresh API",
        "...." => now()
    ]);
});

