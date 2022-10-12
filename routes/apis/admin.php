<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MealPlanController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::group(['middleware' => ['role:admin'], 'prefix' => 'admin', 'as' => 'admin.'], function(){
        // Stores endpoint
        Route::prefix('stores')->controller(StoreController::class)->group(function(){
            Route::post('', 'createStore')->name('create.store');
            Route::get('', 'getAllStores')->name('all.stores');
            Route::get('{store}', 'getSingleStore')->name('get.store');
            Route::put('{store}', 'updateStore')->name('update.store');
            Route::get('{store}/products', 'getStoreProduct')->name('store.product');
            Route::get('{store}/mealplans', 'getStoreMealPlan')->name('store.meal_plan');
        });
        // subadmin endpoint
        Route::prefix('subadmins')->controller(SubAdminController::class)->group(function(){
            Route::get('', 'getAllSubAdmin')->name('all.subadmin');
            Route::post('', 'addSubAdmin')->name('create.subadmin');
            Route::get('{user}', 'getSingleSubAdmin')->name('get.subadmin');
            Route::put('{user}', 'updateSubAdmin')->name('update.subadmin');
        });
        // categroies endpoint
        Route::prefix('categories')->controller(CategoryController::class)->group(function(){
            Route::post('', 'createCategory')->name('create.category')->middleware('role:subadmin');;
            Route::get('', 'getAllCategories')->name('all.category')->middleware('role:subadmin');;
            Route::get('{category}', 'getCategory')->name('category')->middleware('role:subadmin');;
            Route::put('{category}', 'updateCategory')->name('update.category')->middleware('role:subadmin');;
        });

        // categroies endpoint
        Route::prefix('products')->controller(ProductController::class)->group(function(){
            Route::post('', 'createProduct')->name('create.product')->middleware('role:subadmin');
            Route::get('', 'getAllProducts')->name('all.products')->middleware('role:subadmin');;
            Route::get('{product}', 'getProduct')->name('product')->middleware('role:subadmin');;
            Route::put('{product}', 'updateProduct')->name('update.product')->middleware('role:subadmin');;
            Route::put('{product}', 'updateProductToStore')->name('update.store.product');

        });

        Route::prefix('mealplans')->controller(MealPlanController::class)->group(function(){
            Route::post('', 'createMealPlan')->name('create.mealplan');
            Route::get('', 'getAllMealPlans')->name('all.mealplan');
            Route::get('{meal_plan}', 'getMealPlan')->name('get.mealplan');
            Route::put('{meal_plan}', 'updateMealPlanToStore')->name('update.store.mealplan');
        });

        Route::prefix('settings')->controller(SettingController::class)->group(function(){
            Route::post('stickers', 'addSticker')->name('create.sticker');
            Route::get('stickers', 'allStickers')->name('all.sticker');
            Route::get('stickers/{sticker}', 'getSticker')->name('get.sticker');
            Route::post('sliders', 'addSlider')->name('create.slider');
            Route::get('sliders', 'allSliders')->name('all.slider');
            Route::get('sliders/{slider}', 'getSlider')->name('get.slider');
            Route::post('web-contact', 'addWebsiteContact')->name('web-contact');
            Route::get('web-contact', 'getWebsiteContact')->name('get.web-contact');

        });

        Route::prefix('users')->controller(UserController::class)->group(function(){
            Route::get('', 'getAllUsers')->name('users');
            Route::post('', 'addUser')->name('create.user');
        });
        
    });
});
