<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\MealPlanResource;
use App\Http\Resources\Admin\SliderResource;
use App\Http\Resources\Admin\StickerResource;
use App\Models\MealPlan;
use App\Models\Store;
use App\Services\Admin\MealPlanService;
use App\Services\Admin\SettingService;
use App\Services\public\StoreService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    function __construct(
        SettingService $settingService,
        StoreService $storeService,
        MealPlanService $mealPlanService
    )
    {
        $this->settingService = $settingService;
        $this->storeService = $storeService;
        $this->mealPlanService = $mealPlanService;
    }

    function getSlider(){
        $slider = $this->settingService->getSlider();
        return new SliderResource($slider);
    }

    function getSticker(){
        $sticker = $this->settingService->getSticker();
        return new StickerResource($sticker);
    }

    function getStores(){
        $stores = $this->storeService->getAllActiveStore();
        return $stores;
    }

    function getStore(Store $store){
        return $store->getActiveProducts;
    }

    function getMealPlans(Request $request){
        $meal_plans = $this->mealPlanService->getAllMealPlans($request);
        return MealPlanResource::collection($meal_plans);
    }

    function getMealPlan(MealPlan $mealPlan){
        return new MealPlanResource($mealPlan);
    }
    
}
