<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class GenericNamedResource extends JsonResource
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
            "name" => $this->when($this->name, $this->name),
            "is_active" => $this->is_active,
            "product" => $this->when($this->product, $this->product),
            "store" => $this->when($this->store, $this->store),
            "discount" => $this->when($this->pivot->discount, $this->pivot->discount),
            "price" => $this->when($this->pivot->price, $this->pivot->price),
            "free_delivery" => $this->when($this->pivot->free_delivery, $this->pivot->free_delivery)    
        ];
    }
}
