<?php

namespace App\Http\Resources;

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
            "image_location" => $this->image_location,
            "store_map_url" => $this->store_map_url,
            "sub_admin" => $this->whenLoaded($this->user->name ?? 'not assigned to sub admin'),
            "products" => $this->whenLoaded('products', fn() => ProductResource::collection($this->products)),
            "products" => $this->products
        ];
    }
}
