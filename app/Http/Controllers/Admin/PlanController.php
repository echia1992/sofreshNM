<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Plan\PlanFormRequest;
use App\Http\Requests\Admin\Plan\PlanTypeFormRequest;
use App\Http\Resources\Plan\PlanResource;
use App\Http\Resources\Plan\PlanTypeResource;
use App\Models\Plan;
use App\Models\PlanType;
use App\Services\Admin\PlanService;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    function __construct(PlanService $planService)
    {
        $this->planService = $planService;
    }

    function getAllPlans(Request $request){
        return PlanResource::collection(Plan::with('planTypes')->withCount('planTypes')->paginateData($request));
    }

    function getAllPlanType(Request $request){
        return PlanTypeResource::collection(PlanType::with('plan')->paginateData($request));
    }

    function createPlan(PlanFormRequest $request){
        $new_plan = $this->planService->createPlan($request->validated());
        return PlanResource::make($new_plan);
    }

    function createPlanType(PlanTypeFormRequest $request){
        $new_plan_type = $this->planService->createPlanType($request->validated());
        return new PlanTypeResource($new_plan_type);
    }

}
