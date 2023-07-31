<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryPointResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        $store = $this->whenLoaded('store');
        $freeDelivery = $this->whenLoaded('deliveryPointOnFreeDelivery');
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'price' => $this->price,
            'store_name' => $this->store->name ?? '',
            'is_active' => $this->is_active,
            "free_delivery" => $freeDelivery
        ];
    }
}
