<?php

namespace App\Http\Resources\Admin;

use App\Http\Resources\GenericNamedResource;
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
            "meal_plan_type" => $this->mealPlanTypes->name,
            "description" => $this->description,
            "slug" => $this->slug,
            "price" => $this->price,
            "image" => $this->image,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "no_of_products" => $this->whenLoaded("products", $this->products->count()),
            "no_of_stores" => $this->when(! $request->routeIs('public.meal_plans'), $this->whenLoaded("stores", $this->stores->count())) ,
            "products" => $this->whenLoaded("products", GenericNamedResource::collection($this->products))
        ];
    }
}
