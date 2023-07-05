<?php

namespace App\Services\SubAdmin;

use Illuminate\Support\Facades\Auth;

class PlanService
{
    public function __construct() {
    }

    public function authStore() {
        return auth()->user()->store;
    }

    public function getPlanTypeByStore($status) {
        try {
            $plan_types = $this->authStore()->planTypes;

            return $plan_types;
            if (! is_null($status)) {
                return collect($plan_types)->where('pivot.is_active', (bool) $status)->all();
            }

            return $plan_types;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function activatePlanTypeToStore($plan_type) {
        try {
            $store = $this->authStore();
            $check_if_plan_type_exists = $store->planTypes->where('pivot.store_id', $store->id)
                                    ->where('pivot.plan_type_id', $plan_type->id)->first();

            if (! empty($check_if_plan_type_exists)) {
                return response()->json([
                    'status' => false,
                    'message' => 'This Plan has already exists in this store',
                ]);
            }

            $plan_type_data = [
                'plan_id' => $plan_type->plan_id,
                'duration' => $plan_type->duration,
                'assigned_by' => Auth::id(),
                'image' => $plan_type->image,
            ];

            return $store->planTypes()->attach($plan_type->id, $plan_type_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updatePlanTypeToStore($data, $plan_type) {
        try {
            $store = $this->authStore();
            
            $plan_type->stores()->updateExistingPivot($store->id, [
                "is_active" => $data
            ]);

            return $store->planTypes;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
