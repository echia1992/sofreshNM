<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;
use App\Http\Resources\GenericNamedResource;

class ExtraResource extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => $this->price,
            "is_active" => $this->is_active,
            "image" => $this->image ?? '',
            "quantity" => $this->quantity,
            "meta" => $this->meta,
            "products" => GenericNamedResource::collection($this->whenLoaded('products', $this->products)),
            "stores" => GenericNamedResource::collection($this->whenLoaded('stores', $this->stores)),
            "categories" => GenericNamedResource::collection($this->whenLoaded('categories', $this->categories)),
        ];
    }
}
