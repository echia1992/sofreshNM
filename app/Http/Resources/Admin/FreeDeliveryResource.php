<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class FreeDeliveryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {

        $deliveryPoints = $this->whenLoaded('deliveryPointsOnFreeDelivery');
        $noOfdeliveryPoints = $this->whenCounted('deliveryPointsOnFreeDelivery');

        return [
            "id" => $this->id,
            "is_active" => $this->is_active,
            "title" => $this->title,
            "description" => $this->description,
            "start_date" => $this->start_date,
            "end_date" => $this->end_date,
            "delivery_points" => DeliveryPointOnFreeDeliveryResource::collection($deliveryPoints),
            "no_of_delivery_points" => $noOfdeliveryPoints
        ];
    }
}
