<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Plan\PlanFormRequest;
use App\Http\Requests\Admin\Plan\PlanTypeFormRequest;
use App\Http\Resources\Plan\PlanResource;
use App\Http\Resources\Plan\PlanTypeResource;
use App\Http\Resources\SubAdmin\PlanTypeResource as SubAdminPlanTypeResource;
use App\Models\Plan;
use App\Models\PlanType;
use App\Services\Admin\PlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PlanController extends Controller
{
    private $planService;
    public function __construct(PlanService $planService)
    {
        $this->planService = $planService;
    }

    public function getAllPlans(Request $request)
    {
        return PlanResource::collection(Plan::withCount('planTypes')->paginateData($request));
    }

    public function getAllPlanType(Request $request)
    {
        if (request()->user()->isAdmin()) {
            return PlanTypeResource::collection(PlanType::with('plan')->withCount('reviews')->paginateData($request));
        }

        if (request()->user()->isSubAdmin()) {
            $store = auth()->user()->store;
            $planTypes = DB::select(
                "SELECT plans.name as plan_name, plan_types.name, plan_types.slug, plan_types.image, plan_types.description,
                plan_types.duration, plan_types.is_active, plan_type_store.is_active as is_available
                FROM plan_types
                JOIN plans
                ON plan_types.plan_id = plans.id 
                JOIN plan_type_store 
                ON
                plan_types.id = plan_type_store.plan_type_id AND plan_type_store.store_id = ?", [$store->id]
            );
            return SubAdminPlanTypeResource::collection($planTypes);
        }
    }

    public function createPlan(PlanFormRequest $request, Plan $plan)
    {
        $new_plan = $this->planService->createPlan($request->validated(), $plan);
        return PlanResource::make($new_plan);
    }

    public function createPlanType(PlanTypeFormRequest $request, PlanType $planType)
    {
        $new_plan_type = $this->planService->createPlanType($request->validated(), $planType);

        return new PlanTypeResource($new_plan_type);
    }
}
