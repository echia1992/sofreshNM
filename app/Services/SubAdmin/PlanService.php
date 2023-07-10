<?php

namespace App\Services\SubAdmin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlanService
{
    public function __construct() {
    }

    public function authStore() {
        return auth()->user()->store;
    }

    public function getPlanTypeByStore(Request $request) {
        try {
            $planTypes = $this->authStore()->planTypes();

            if($request->has('is_active')){
                return $planTypes->wherePivot('is_active', $request->boolean('is_active'))->paginate(10);
            }

            return $planTypes->paginate(10);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function activatePlanTypeToStore($plan_type) {
        try {
            $store = $this->authStore();

            $plan_type_data = [
                'plan_id' => $plan_type->plan_id,
                'duration' => $plan_type->duration,
                'assigned_by' => Auth::id(),
                'image' => $plan_type->image,
            ];

            $check_if_plan_type_exists = $store->planTypes->where('pivot.store_id', $store->id)
                                    ->where('pivot.plan_type_id', $plan_type->id)->first();

            if (! empty($check_if_plan_type_exists)) {
                 return $store->planTypes()->attach($plan_type->id, $plan_type_data);
            }
            return $store->planTypes()->updateExistingPivot($plan_type->id, $plan_type_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updatePlanTypeToStore(Request $request, $planType) {
        try {
            $store = $this->authStore();

            $plan_type_data = [
                'plan_id' => $planType->plan_id,
                'duration' => $planType->duration,
                'assigned_by' => Auth::id(),
                'image' => $planType->image,
                'is_active' => $request->is_active
            ];

            $store_plan = $store->planTypes()->where('plan_type_id', $planType->id)->first();

            if (empty($store_plan)) {
                $store->planTypes()->attach($planType->id, $plan_type_data);
            }

            return $store->planTypes()->updateExistingPivot($planType->id, $plan_type_data);

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
