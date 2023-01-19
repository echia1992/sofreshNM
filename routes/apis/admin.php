<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ExtraController;
use App\Http\Controllers\Admin\MealPlanController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Middleware\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
            Route::post('{store?}', 'createStore')->name('create.store');
            Route::get('', 'getAllStores')->name('all.stores');
            Route::get('{store}', 'getSingleStore')->name('get.store');
            Route::put('{store}', 'updateStore')->name('update.store');
            Route::get('{store}/products', 'getStoreProduct')->name('store.product');
            Route::get('{store}/extras', 'getStoreExtras')->name('store.extra');
            Route::get('{store}/mealplans', 'getStoreMealPlan')->name('store.meal_plan');
        });
        // subadmin endpoint
        Route::prefix('subadmins')->controller(SubAdminController::class)->group(function(){
            Route::get('', 'getAllSubAdmin')->name('all.subadmin');
            Route::post('', 'addSubAdmin')->name('create.subadmin');
            Route::get('{user}', 'getSingleSubAdmin')->name('get.subadmin');
            Route::put('{user}', 'updateSubAdmin')->name('update.subadmin');
        });
      
        // products endpoint
        Route::prefix('products')->controller(ProductController::class)->group(function(){
            Route::put('{product}', 'updateProductToStore')->name('update.store.product');
        });

        //extras
        Route::prefix('extras')->controller(ExtraController::class)->group(function(){
            Route::put('{extra}', 'updateExtraProductToStore')->name('update.extra.store');
        });

        Route::prefix('plans')->controller(PlanController::class)->group(function(){
            Route::post('{plan?}', 'createPlan')->name('create.plan');
            Route::post('plan-type/{plan_type?}', 'createPlanType')->name('create.plan.type');
            Route::get('plan-type', 'getAllPlanType')->name('all.plan.type');
        });

        Route::prefix('mealplans')->controller(MealPlanController::class)->group(function(){
            Route::post('types', 'createMealPlanType')->name('create.mealplan.type');
            Route::get('types', 'getAllMealPlanTypes')->name('all.mealplan.type');
            Route::post('', 'createMealPlan')->name('create.mealplan');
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
            Route::post('free-deliveries', 'addFreeDelivery')->name('free-delivery.create');
            Route::get('free-deliveries', 'getFreeDelivery')->name('free-delivery.get');
            Route::post('discounts', 'addDiscount')->name('add.discount');
            Route::get('discounts', 'getDiscount')->name('get.discount');
        });

        Route::prefix('users')->controller(OrderController::class)->group(function(){
            Route::get('orders', 'getAllOrders')->name('admin.orders');
            Route::get('orders/{order:reference}', 'getSingleOrder')->name('admin.single.order');
        });

        Route::prefix('users')->controller(UserController::class)->group(function(){
            Route::get('', 'getAllUsers')->name('users');
            Route::post('', 'addUser')->name('create.user');
        });

        Route::prefix('blogs')->controller(BlogController::class)->group(function(){
            Route::post('categories', 'createBlogCategory')->name('create.blog.category');
            Route::post('', 'createBlog')->name('create.blog');
            Route::get('categories', 'allBlogCategories')->name('all.blog.category');
            Route::get('', 'allBlogs')->name('all.blog');
        });

        Route::prefix('dashboard')->controller(DashboardController::class)->group(function(){
            Route::get('stores/count', 'storeCount')->name('store.count');
        });
        
    });

});
