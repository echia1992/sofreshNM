<?php

namespace App\Services\Admin;

use App\Models\Plan;
use App\Models\PlanType;
use Illuminate\Support\Facades\DB;

class PlanService {
    private $plan;
    private $planType;
    function __construct()
    {
        $this->plan = new Plan();
        $this->planType = new PlanType();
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
                ['id' => $plan_type?->id ],    
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function addPlanToStore($data){
        
    }
}