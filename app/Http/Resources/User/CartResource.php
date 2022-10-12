<?php

namespace App\Http\Resources\User;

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
            'product' => $this->when($this->product, $this->product->name),
            'meal_plan' => $this->when($this->mealPlan, $this->mealPlan->name),
            'store' => $this->store->name,
            "quantity" => $this->quantity
        ];
    }
}
