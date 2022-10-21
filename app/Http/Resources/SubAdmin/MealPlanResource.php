<?php

namespace App\Http\Resources\SubAdmin;

use Illuminate\Http\Resources\Json\JsonResource;

class MealPlanResource extends JsonResource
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
            "parent_id" => $this->id,
            'id' => $this->pivot->id,
            'meal_plan_name' => $this->name,
            "slug" => $this->slug,
            "price" => $this->pivot->price,
            "is_active" => $this->pivot->is_active,
            "discount" => $this->pivot->discount,
            "quantity" => $this->pivot->quantity,
            "free_delivery" => $this->pivot->free_delivery,
            "image" => $this->when($this->image, $this->image),
            "store_image" => $this->when($this->pivot->image, $this->pivot->image),
            "products" => ProductResource::collection($this->whenLoaded('products'))
        ];
    }
}
