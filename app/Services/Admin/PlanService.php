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


    function createPlan($data){
        try {
            return $this->plan->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function createPlanType($data){
        try {
            return $this->planType->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function addPlanToStore($data){
        
    }
}