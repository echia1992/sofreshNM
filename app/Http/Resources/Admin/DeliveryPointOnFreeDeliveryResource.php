<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class DeliveryPointOnFreeDeliveryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $deliveryPoint = $this->whenLoaded('deliveryPoint');
        return [
            "id" => $this->id,
            "free_delivery" => $this->free_delivery_id,
            "is_active" => $this->is_active,
            "delivery_point" => DeliveryPointResource::make($deliveryPoint)
        ];
    }
}
