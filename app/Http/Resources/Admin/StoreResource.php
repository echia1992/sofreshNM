<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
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
            "id" => $this->id,
            "slug" => $this->slug,
            "store_name" => $this->name,
            "email" => $this->email,
            "phone_no" => $this->phone_no,
            "image" => $this->image,
            "is_active" => $this->is_active,
            "store_map_url" => $this->store_map_url,
            "sub_admin" => $this->whenLoaded('user', $this->user->name),
            "longitude" => $this->longitude,
            "latitude" => $this->latitude,
            "no_of_products" => $this->whenLoaded('products', $this->products->count()),
            "no_of_meal_plans" => $this->whenLoaded("mealPlans", $this->mealPlans->count()),
            "products" => $this->when(!$request->routeIs('admin.all.stores'), 
                            $this->whenLoaded('products', fn() => GenericPivotResource::collection($this->products))),
            "mealplans" => $this->when(!$request->routeIs('admin.all.stores'), 
                            $this->whenLoaded('mealPlans', fn() => MealPlanResource::collection($this->mealPlans)))
        ];
    }
}
