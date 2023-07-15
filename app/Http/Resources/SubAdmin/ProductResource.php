<?php

namespace App\Http\Resources\SubAdmin;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        return [
            "name" => $this->name,
            "image" => json_decode($this->image),
            "slug" => $this->slug,
            "price" => $this->price,
            "is_active" => $this->is_active,
            "is_available" => $this->is_available == null || false ? false : true
        ];
    }
}
