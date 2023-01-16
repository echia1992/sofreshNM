<?php

namespace App\Services\SubAdmin;

use App\Models\MealPlan;
use Illuminate\Support\Facades\Auth;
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

    function getPlanTypeByStore($status){
        try {
            $plan_types = $this->authStore()->planTypes;
            return $plan_types;
            if(!is_null($status)) {
                return collect($plan_types)->where('pivot.is_active', (bool)$status)->all();
            }
            return $plan_types;
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function activatePlanTypeToStore($plan_type){
        try {
            $store = $this->authStore();
            $check_if_plan_type_exists = $store->planTypes->where('pivot.store_id', $store->id)
                                    ->where('pivot.plan_type_id', $plan_type->id)->first();
                                    
            if(!empty($check_if_plan_type_exists)){
                return response()->json([
                    "status" => false,
                    "message" => "This Plan has already exists in this store" 
                ]);
            }

            $plan_type_data = [
                "plan_id" => $plan_type->plan_id,
                "duration" => $plan_type->duration,
                "assigned_by" => Auth::id(),
                "image" => $plan_type->image,
            ];
        
            return $store->planTypes()->attach($plan_type->id, $plan_type_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function updatePlanTypeToStore($data, $plan_type){
        try {
            $store = $this->authStore();
            
            $plan_type->stores()->updateExistingPivot($store->id,
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );

            return $store->planTypes;

        } catch (\Throwable $th) {
            throw $th;
        }
    }



}