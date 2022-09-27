<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubAdmin\MealPlanResource;
use App\Models\MealPlan;
use App\Services\SubAdmin\MealPlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class MealPlanController extends Controller
{
    
    public function __construct(MealPlanService $mealPlanService){
        $this->mealPlanService = $mealPlanService;
    }

    function getStoreMealPlans(Request $request){
        $store_meal_plans = $this->mealPlanService->getMealPlanByStore($request->input('is_active'));
        return MealPlanResource::collection($store_meal_plans);
    }

    function updateMealPlanToStore(Request $request, MealPlan $mealPlan){
        $data = $request->validate([
            "is_active" => ['bail','required', Rule::in([true, false])],
        ]);

        $update_meal_plan_to_store = $this->mealPlanService->updateMealPlanToStore($mealPlan, $data);
        return MealPlanResource::collection($update_meal_plan_to_store);
    }
}
