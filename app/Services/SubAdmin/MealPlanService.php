<?php

namespace App\Services\SubAdmin;

use App\Models\MealPlan;
use Illuminate\Support\Facades\DB;

class MealPlanService {
    
    function __construct(MealPlan $mealPlan)
    {
        $this->mealPlan = $mealPlan;
    }

    function authStore(){
        return auth()->user()->store;
    }

    function getMealPlanByStore($status){
        try {
            $meal_plans = $this->authStore()->mealPlans;
            if(!is_null($status)) {
                return collect($meal_plans)->where('pivot.is_active', (bool)$status)->all();
            }
            return $meal_plans;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateMealPlanToStore($mealPlan, $data){
        try {
            $store_id = $this->authStore()->id;
            $mealPlan->stores()->sync([ 
                $store_id => 
                array_merge($data, ['assigned_by' => auth()->user()->id])
            ]);
            return $this->authStore()->mealPlans;
        } catch (\Throwable $th) {
            throw $th;
        }
    }



}