<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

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
            "id" => $this->id,
            "name" => $this->name,
            "description" => $this->description,
            "slug" => $this->slug,
            "price" => $this->price,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "no_of_products" => $this->products->count(),
            "no_of_stores" => $this->whenLoaded("stores", $this->stores->count()),
            "products" => $this->whenLoaded("products", fn() => GenericPivotResource::collection($this->products)),
            "stores" => $this->stores->map(function($store){
                return ["store_name" => $store->name];
            }),
        ];
    }
}
