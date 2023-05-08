<?php

namespace App\Http\Resources\Admin;

use App\Http\Resources\GenericNamedResource;
use Illuminate\Http\Resources\Json\JsonResource;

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
        $products = $this->whenLoaded('products');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'price' => $this->price,
            'is_active' => $this->is_active,
            'image' => $this->image ?? '',
            'quantity' => $this->quantity,
            'meta' => $this->meta,
            'products' => GenericNamedResource::collection($products),
        ];
    }
}
