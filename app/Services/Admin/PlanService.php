<?php

namespace App\Services\Admin;

use App\Models\Plan;
use App\Models\PlanType;

class PlanService
{
    private $plan;

    private $planType;

    public function __construct()
    {
        $this->plan = new Plan();
        $this->planType = new PlanType();
    }

    public function createPlan($data, $plan)
    {
        try {
            return $this->plan->updateOrCreate(
                ['id' => $plan->id ?? ''],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createPlanType($data, $plan_type)
    {
        try {
            return $this->planType->updateOrCreate(
                ['id' => $plan_type?->id],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addPlanToStore($data)
    {
    }
}
