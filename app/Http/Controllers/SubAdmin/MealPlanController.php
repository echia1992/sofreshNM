<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MealPlan\UpdateMealPlanToStore;
use App\Http\Requests\PlanType\UpdatePlanTypeToStoreRequest;
use App\Http\Resources\SubAdmin\MealPlanResource;
use App\Models\MealPlan;
use App\Models\PlanType;
use App\Services\SubAdmin\MealPlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Response;

class MealPlanController extends Controller
{
    
    public function __construct(MealPlanService $mealPlanService){
        $this->mealPlanService = $mealPlanService;
    }

    function getStoreMealPlans(Request $request){
        $store_meal_plans = $this->mealPlanService->getMealPlanByStore($request->input('is_active'));
        return MealPlanResource::collection($store_meal_plans);
    }

    function updateMealPlanToStore(UpdateMealPlanToStore $request, MealPlan $mealPlan){
        $update_meal_plan_to_store = $this->mealPlanService->updateMealPlanToStore(
            $mealPlan, 
            $request->validated()
        );
        return Response::successResponse(
            "MealPlan Updated",
            MealPlanResource::collection($update_meal_plan_to_store)    
        );
    }

    function getStorePlanType(Request $request){
        $store_plan_types = $this->mealPlanService->getPlanTypeByStore($request->input('is_active'));
        return $store_plan_types;
    }

    function activatePlanTypeToStore(PlanType $plan_type){
        try {
            $plan_type_data = [
                "plan_id" => $plan_type->plan_id,
                "duration" => $plan_type->duration,
                "assigned_by" => Auth::id(),
                "image" => $plan_type->image
            ];
          
            return Auth::user()->store->planTypes()->attach($plan_type->id, $plan_type_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updatePlanTypeToStore(UpdatePlanTypeToStoreRequest $request, PlanType $planType){
        $update_plan_type_to_store = $this->mealPlanService->updatePlanTypeToStore($request->validated(), $product);
        return $update_plan_type_to_store;
        // return Response::successResponse(
        //     "Product Updated",
        //     ProductResource::collection($update_product_to_store)
        // );
    }
}
