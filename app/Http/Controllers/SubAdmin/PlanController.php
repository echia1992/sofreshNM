<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Models\PlanType;
use App\Services\Admin\PlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class PlanController extends Controller
{
    private $planService;
    
    public function __construct(PlanService $planService) {
        $this->planService = $planService;
    }

    public function getStorePlanType(Request $request) {
        $store_plan_types = $this->planService->getPlanTypeByStore($request->input('is_active'));

        return $store_plan_types;
    }

    public function activatePlanTypeToStore(PlanType $plan_type) {
        return $this->planService->activatePlanTypeToStore($plan_type);
    }

    public function updatePlanTypeToStore(UpdatePlanTypeToStoreRequest $request, PlanType $planType) {
        $update_plan_type_to_store = $this->planService->updatePlanTypeToStore($request->validated(), $product);

        return $update_plan_type_to_store;
        // return Response::successResponse(
        //     "Product Updated",
        //     ProductResource::collection($update_product_to_store)
        // );
    }
}
