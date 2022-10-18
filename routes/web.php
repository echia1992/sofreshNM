<?php

use App\Mail\WelcomeSubAdminMessage;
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

Route::get('/', function () {
    // return base_path() . '/public/img/hi.png';
    $invoice = App\Models\User::find(1);
 
    return new App\Mail\WelcomeSubAdminMessage($invoice, Str::random(10));
});
