<?php

namespace App\Http\Resources\SubAdmin;

use App\Models\Product;
use Illuminate\Http\Resources\Json\JsonResource;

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
            "id" => $this->pivot->id,
            'product_name' => $this->name,
            'description' => $this->description ?? '',
            "slug" => $this->slug,
            "price" => $this->pivot->price,
            "is_active" => $this->pivot->is_active,
            "discount" => $this->pivot->discount,
            "quantity" => $this->pivot->quantity,
            "free_delivery" => $this->pivot->free_delivery,
            "image" => $this->when($this->image, $this->image),
            "store_product_image" => $this->when($this->pivot->image, $this->pivot->image)  
        ];
    }


}
