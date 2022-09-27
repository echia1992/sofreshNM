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
            "name" => $this->names,
            "description" => $this->description,
            "slug" => $this->slug,
            "price" => $this->price,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "products" => $this->products,
            "stores" => $this->whenLoaded('stores', fn() => StoreResource::collection($this->store)),
        ];
    }
}
