<?php

namespace App\Services\Admin;

use App\Models\MealPlan;
use App\Models\MealPlanType;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class MealPlanService {
    
    function __construct(
        MealPlan $mealPlan,
        MealPlanType $mealPlanType,
    )
    {
        $this->mealPlan = $mealPlan;
        $this->mealPlanType = $mealPlanType;
    }

    function createMealPlanType($data){
        try {
            return $this->mealPlanType->updateOrCreate(
                ["name" => $data['name']],
                Arr::except($data, $data['name'])
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllMealPlanTypes($request){
        try {
            return $this->mealPlanType->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }



    function createMealPlan($data){
        DB::transaction(function () use($data) {
            $this->mealPlan = $this->mealPlan->updateOrCreate(
                ["name" => $data['name']],
                Arr::except($data, $data['name'])
            );
            $this->mealPlan->products()->syncWithPivotValues(
                $data['products_id'], ['meal_plan_type_id' => $data['meal_plan_type_id']]
            );
        });
        return $this->mealPlan;
    }

    function getAllMealPlans($request){
        try {
            return $this->mealPlan->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateMealPlanToStore($meal_plan, $data){
        try {
            $store = $meal_plan->stores()->where('store_id', $data['store_id'])->first();
            if(empty($store)) {
                $meal_plan->stores()->attach($data['store_id'],
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );
                return $meal_plan->stores;
            }
            $meal_plan->stores()->updateExistingPivot($data['store_id'],
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );
            return $meal_plan->stores;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}