<?php

namespace App\Http\Resources\User;

use App\Http\Resources\SubAdmin\MealPlanResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'product' => $this->when(
                $this->product_id, 
                $this->store->getActiveProducts->where(
                    'pivot.product_id', 
                    $this->product_id
                )->pluck('pivot')
            ),
            'meal_plan' => $this->when(
                $this->meal_plan_id, 
                $this->store->getActiveMealPlans->where(
                    'pivot.meal_plan_id', 
                    $this->meal_plan_id
                )->pluck('pivot')
            ),   
            'store' => $this->store->name,
            "quantity" => $this->quantity,
            "total_amount" => $this->total_amount
        ];
    }
}
