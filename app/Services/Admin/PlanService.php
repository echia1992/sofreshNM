<?php

namespace App\Services\Admin;

use App\Models\Plan;
use App\Models\PlanType;

class PlanService
{
    private $plan;

    private $planType;

    public function __construct(
        Plan $plan,
        PlanType $planType
    ) {
        $this->plan = $plan;
        $this->planType = $planType;
    }

    public function createPlan($data, $plan) {
        try {
            return $this->plan->updateOrCreate(
                ['id' => $plan->id ?? ''],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createPlanType($data, $plan_type) {
        try {
            return $this->planType->updateOrCreate(
                ['id' => $plan_type?->id],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getPlanTypeById($plan_id){
        return $this->planType->where('id', $plan_id)->first();
    }
}
