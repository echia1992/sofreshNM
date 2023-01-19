<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class GenericPivotResource extends JsonResource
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
            "id" => $this->when($this->id, $this->id),
            "description" => $this->when($this->description, $this->description),
            "pivot_id" => $this->pivot->id,
            "slug" => $this->slug,
            "name" => $this->when($this->name, $this->name),
            "is_active" => $this->when($this->pivot->is_active, $this->pivot->is_active),
            "product" => $this->when($this->product, $this->product),
            "store" => $this->when($this->store, $this->store),
            "extra" => $this->when($this->extra, $this->extra),
            "discount" => $this->when($this->pivot->discount, $this->pivot->discount),
            "quantity" => $this->when($this->pivot->quantity, $this->pivot->quantity),
            "price" => $this->when($this->pivot->price, $this->pivot->price),
            "image" => $this->when($this->image, $this->image),
            "store_image" => $this->when($this->pivot->image, $this->pivot->image),
            "free_delivery" => $this->when($this->pivot->free_delivery, $this->pivot->free_delivery)    
        ];
    }
}
