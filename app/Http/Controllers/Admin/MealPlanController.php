<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MealPlan\MealPlanFormRequest;
use App\Http\Resources\Admin\GenericPivotResource;
use App\Http\Resources\Admin\MealPlanResource;
use App\Models\MealPlan;
use App\Services\Admin\MealPlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class MealPlanController extends Controller
{
    function __construct(MealPlanService $mealPlanService){
        $this->mealPlanService = $mealPlanService;
    }

    function createMealPlan(MealPlanFormRequest $request){
        return $this->mealPlanService->createMealPlan($request->validated());
    }

    function getAllMealPlans(Request $request){
        $all_meal_plans = $this->mealPlanService->getAllMealPlans($request);
        return Response::successResponse('Meal plans', MealPlanResource::collection($all_meal_plans));
    }

    function getMealPlan(MealPlan $mealPlan){
        return Response::successResponse("Meal Plan Found", new MealPlanResource($mealPlan));
    }

    function updateMealPlanToStore(MealPlan $mealPlan, Request $request){
        $data = $request->validate([
            "is_active" => ['bail','required', Rule::in([true, false])],
            "store_id" => ['bail', 'required', 'exists:stores,id']
        ]);
        $updated_meal_plan = $this->mealPlanService->updateMealPlanToStore($mealPlan, $data);
        return Response::successResponse("MealPlan Updated To Store", GenericPivotResource::collection($updated_meal_plan));
    }
}
