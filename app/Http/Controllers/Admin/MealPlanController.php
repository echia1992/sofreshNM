<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MealPlan\MealPlanFormRequest;
use App\Http\Requests\MealPlan\UpdateMealPlanToStore;
use App\Http\Resources\Admin\GenericPivotResource;
use App\Http\Resources\Admin\MealPlanResource;
use App\Http\Resources\MealPlanTypeResource;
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

    function createMealPlanType(Request $request){
        $data = $request->validate([
            "name" => ['bail', 'required', 'string'],
            "description" => ['bail', 'required', 'string'],
            "image" => ['bail', 'required', 'array'],
            "is_active" => ['bail', 'nullable', Rule::in([true, false])],
            "meta" => ['bail', 'nullable', 'array']
        ]);
        $meal_plan_type = $this->mealPlanService->createMealPlanType($data);
        return new MealPlanTypeResource($meal_plan_type);
    }

    function getAllMealPlanTypes(Request $request){
        $meal_plan_types = $this->mealPlanService->getAllMealPlanTypes($request);
        return MealPlanTypeResource::collection($meal_plan_types);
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

    function updateMealPlanToStore(MealPlan $mealPlan, UpdateMealPlanToStore $request){
        $updated_meal_plan = $this->mealPlanService->updateMealPlanToStore(
            $mealPlan,
            $request->validated() 
        );
        return Response::successResponse("MealPlan Updated To Store", GenericPivotResource::collection($updated_meal_plan));
    }
}
