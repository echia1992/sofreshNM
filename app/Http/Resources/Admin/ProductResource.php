<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProductResource extends JsonResource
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
            "image" => $this->image,
            "slug" => $this->slug,
            "price" => $this->price,
            "discount" => $this->discount,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "categories" => $this->whenLoaded('categories', fn() => StoreResource::collection($this->categories)),
            "stores" => $this->whenLoaded('stores', fn() => StoreResource::collection($this->store)),
        ];
    }
}
