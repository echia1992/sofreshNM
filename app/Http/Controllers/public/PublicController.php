<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\MealPlanResource;
use App\Http\Resources\Admin\SliderResource;
use App\Http\Resources\Admin\StickerResource;
use App\Http\Resources\GenericNamedResource;
use App\Http\Resources\Plan\PlanResource;
use App\Models\FreeDelivery;
use App\Models\MealPlan;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Store;
use App\Services\Admin\MealPlanService;
use App\Services\Admin\SettingService;
use App\Services\public\PublicService;
use App\Services\public\StoreService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceResponse;
use Illuminate\Validation\Rule;

class PublicController extends Controller
{
    function __construct(
        SettingService $settingService,
        StoreService $storeService,
        MealPlanService $mealPlanService,
        PublicService $publicService
    )
    {
        $this->settingService = $settingService;
        $this->storeService = $storeService;
        $this->mealPlanService = $mealPlanService;
        $this->publicService = $publicService;
    }

    function displayCollection($query, $request){
        $query->where('is_active', true)
        ->when($request->slug, function($query) use($request){
            $query->where('slug', $request->input('slug'));
        })->when($request->search, function($query) use($request){
            $query->where('name', 'like', '%' . $request->search . '%');
        });

        return $query->inRandomOrder()->paginate($request->page_size ?? 10);
    }

    function getSlider(){
        $slider = $this->settingService->getSlider();
        return new SliderResource($slider);
    }

    function getSticker(){
        $sticker = $this->settingService->getSticker();
        return new StickerResource($sticker);
    }

    function getActiveFreeDelivery(Request $request){
        return FreeDelivery::where('is_active', true)
                            ->where('store_id', $request->get('store_id'))->first();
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

    function getAllProducts(Request $request){
        $query = Product::query();

        $result = $this->displayCollection($query, $request);

        return GenericNamedResource::collection($result);
    }

    function getPlan(Request $request){
        try {
            return Plan::select(['name', 'slug'])->where('is_active', true)
                                                ->inRandomOrder()
                                                ->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
    function getPlanType(Request $request, Plan $plan){
        try {

            $response = Plan::where('slug', $plan->slug)->with(['planTypes' => function($query) use($request){
                $this->displayCollection($query, $request);
            }])->get();

            return PlanResource::collection($response);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addComplain(Request $request){
        
        $validated_data = $request->validate([
            'name' => ['bail', 'required', 'max:256'],
            "email" => ['bail', 'required', 'email:filter', 'max:256'],
            "phone_no" => ['bail', 'required', 'numeric', 'digits:11'],
            "subject" => ['bail', 'required', Rule::in([])],
            "content" => ['bail', 'required', 'max:256']
        ]);

        return $this->publicService->addComplain($validated_data);
    }
    
}
