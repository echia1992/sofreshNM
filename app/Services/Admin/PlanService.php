<?php

namespace App\Services\Admin;

use App\Models\Plan;
use App\Models\PlanType;
use Illuminate\Support\Facades\DB;

class PlanService {
    function __construct(
        Plan $plan,
        PlanType $planType
    )
    {
        $this->plan = $plan;
        $this->planType = $planType;
    }


    function createPlan($data, $plan){
        try {
            return $this->plan->updateOrCreate(
                ['id' => $plan->id ?? ''],    
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function createPlanType($data, $plan_type){
        try {
            return $this->planType->updateOrCreate(
                ['id' => $plan_type->id ?? ''],    
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function addPlanToStore($data){
        
    }
}