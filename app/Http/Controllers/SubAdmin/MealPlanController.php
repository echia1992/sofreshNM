<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MealPlan\UpdateMealPlanToStore;
use App\Http\Resources\SubAdmin\MealPlanResource;
use App\Models\MealPlan;
use App\Services\SubAdmin\MealPlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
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
}
