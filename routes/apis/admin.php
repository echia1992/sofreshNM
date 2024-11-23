<?php

use App\Http\Controllers\Admin\AboutUsController;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ComplaintController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DeliveryPointController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\ExtraController;
use App\Http\Controllers\Admin\MarketingItemController;
use App\Http\Controllers\Admin\NavigationController;
use App\Http\Controllers\Admin\NewsLetterController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\OutletController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\PolicyController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StoreController;
use App\Http\Controllers\Admin\SubAdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\WebsiteContentController;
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
    Route::group(['middleware' => ['role:admin'], 'prefix' => 'admin', 'as' => 'admin.'], function () {
        // Stores endpoint
        Route::prefix('stores')->controller(StoreController::class)->group(function () {
            Route::post('', 'createStore')->name('create.store');
            Route::put('{store:slug}', 'createStore')->name('update.store');
            Route::get('', 'getAllStores')->name('all.stores');
            Route::get('{store}', 'getSingleStore')->name('get.store');
            Route::get('{store}/products', 'getStoreProduct')->name('store.product');
            Route::get('{store}/extras', 'getStoreExtras')->name('store.extra');
        });
        // subadmin endpoint
        Route::prefix('subadmins')->controller(SubAdminController::class)->group(function () {
            Route::get('', 'getAllSubAdmin')->name('all.subadmin');
            Route::post('', 'addSubAdmin')->name('create.subadmin');
            Route::put('{user?}', 'addSubAdmin')->name('update.subadmin');
            Route::get('{user}', 'getSingleSubAdmin')->name('get.subadmin');
        });

        // products endpoint
        Route::prefix('products')->controller(ProductController::class)->group(function () {
            Route::put('{product}', 'updateProductToStore')->name('update.store.product');
        });

        //extras
        Route::prefix('extras')->controller(ExtraController::class)->group(function () {
            Route::put('{extra}', 'updateExtraProductToStore')->name('update.extra.store');
        });

        Route::prefix('plans')->controller(PlanController::class)->group(function () {
            Route::post('{plan?}', 'createPlan')->name('create.plan');
            Route::get('plan-types', 'getAllPlanType')->name('all.plan.type');
        });

        Route::prefix('plan-types')->controller(PlanController::class)->group(function () {
            Route::post('{planType?}', 'createPlanType')->name('create.plan.type');
        });

        Route::prefix('settings')->controller(SettingController::class)->group(function () {
            Route::post('stickers', 'addSticker')->name('create.sticker');
            Route::put('stickers/{sticker}', 'addSticker')->name('update.sticker');
            Route::get('stickers', 'allStickers')->name('all.sticker');
            Route::get('stickers/{sticker}', 'getSticker')->name('get.sticker');
            Route::post('sliders', 'addSlider')->name('create.slider');
            Route::get('sliders', 'allSliders')->name('all.slider');
            Route::get('sliders/{slider}', 'getSlider')->name('get.slider');
            Route::post('web-contact', 'addWebsiteContact')->name('web-contact');
            Route::get('web-contact', 'getWebsiteContact')->name('get.web-contact');
            Route::post('free-deliveries', 'addFreeDelivery')->name('free-delivery.create');
            Route::get('free-deliveries', 'getFreeDelivery')->name('free-delivery.get');
            Route::get('free-deliveries/{freeDelivery}', 'getSingleFreeDelivery');
            Route::patch('free-deliveries/delivery-points/toggle-status', 'toggleDeliveryPointFreeDeliveryStatus');
            Route::post('discounts', 'addOrUpdateDiscount')->name('add.discount');
            Route::get('discounts', 'getDiscounts')->name('get.discounts');
            Route::get('discounts/{discount}', 'getDiscount')->name('get.discount');
            Route::put('discounts/{discount}', 'addOrUpdateDiscount')->name('update.discount');
            Route::patch('discounts/{discount}/product-on-discounts/{productOnDiscount}', 'toggleProductDiscountStatus')->name('toggle.discount');
            Route::get('products-plan_types', 'productPlanTypes');
            Route::apiResource('coupons', CouponController::class)->scoped(['coupon' => 'code']);
            Route::apiResource('abouts', AboutUsController::class);
            Route::apiResource('policies', PolicyController::class);
            Route::apiResource("complaints", ComplaintController::class);

        });

        Route::prefix('users')->controller(OrderController::class)->group(function () {
            Route::get('orders', 'getAllOrders')->name('orders');
            Route::get('orders/{order:reference}', 'getSingleOrder')->name('order');
            Route::put('orders/{order:reference}', 'changeOrderStore')->name('change.order');
        });

        Route::prefix('users')->controller(UserController::class)->group(function () {
            Route::get('', 'getAllUsers')->name('users');
            Route::get('{user}', 'show')->name('user');
            Route::post('', 'addUser')->name('create.user');
            Route::put('{user}', 'update')->name('update.user');

        });

        Route::prefix('blogs')->controller(BlogController::class)->group(function () {
            Route::post('', 'createBlog')->name('create.blog');
            Route::get('', 'allBlogs')->name('all.blog');
            Route::get('{blog}', 'show');
            Route::put('{blog}', 'update');


        });

        Route::post('blog-categories', [BlogController::class, 'createBlogCategory'])->name('create.blog.category');
        Route::get('blog-categories',   [BlogController::class, 'allBlogCategories'])->name('all.blog.category');
        Route::get('blog-categories/{blogCategory}',   [BlogController::class, 'showBlogCategory']);
        Route::put('blog-categories/{blogCategory}',   [BlogController::class, 'updateBlogCategory']);





        Route::prefix('dashboard')->controller(DashboardController::class)->group(function () {
            Route::get('stores/count', 'storeCount')->name('store.count');
            Route::get('total-order', 'getTotalOrderByTime');
        });

        Route::prefix('delivery-points')->controller(DeliveryPointController::class)->group(function () {
            Route::post('', 'addDeliveryPoint')->name('store.deliveryPoint');
            Route::put('{deliveryPoint}', 'addDeliveryPoint')->name('update.deliveryPoint');
            Route::get('', 'allDeliveryPoints');
        });

        Route::apiResource('marketing-items', MarketingItemController::class);
        Route::apiResource('reviews', ReviewController::class);
        Route::apiResource('news-letters', NewsLetterController::class);
        Route::apiResource('website-contents', WebsiteContentController::class);
        Route::apiResource('navigations', NavigationController::class);
        Route::apiResource('outlets', OutletController::class);
        Route::get('exports', ExportController::class);
    });
});
