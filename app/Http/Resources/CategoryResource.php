<?php

namespace App\Http\Resources;

use App\Http\Resources\Admin\ProductResource;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        $no_of_product = $this->products->count();
        $products = $this->whenLoaded('products');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'slug' => $this->slug,
            'image' => $this->image,
            'minimum_price' => $this->minimum_price,
            'is_active' => $this->is_active,
            'no_of_products' => $this->whenCounted('products', $no_of_product),
            'products' => ProductResource::collection($products),
        ];
    }
}
