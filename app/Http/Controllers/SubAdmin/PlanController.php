<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Plan\PlanTypeResource;
use App\Models\PlanType;
use App\Services\SubAdmin\PlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PlanController extends Controller
{
    private $planService;

    public function __construct(PlanService $planService)
    {
        $this->planService = $planService;
    }

    public function getStorePlanType(Request $request)
    {
        $store_plan_types = $this->planService->getPlanTypeByStore($request);
        return PlanTypeResource::collection($store_plan_types);
    }

    public function activatePlanTypeToStore(PlanType $planType)
    {
        return $this->planService->activatePlanTypeToStore($planType);
    }

    public function updatePlanTypeToStore(Request $request, PlanType $planType)
    {

        $request->validate([
            'is_active' => [
                'bail',
                'required',
                'boolean'
            ]
        ]);

        $this->planService->updatePlanTypeToStore($request, $planType);
        return response()->json([
            "status" => true,
            "message" => "Plan added to store"
        ]);
    }
}
