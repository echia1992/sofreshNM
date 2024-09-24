<?php

namespace App\Http\Resources\Admin;

use Carbon\Carbon;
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

        $start_date = Carbon::parse($this->start_date, 'UTC')->isoFormat('Do MMM, YYYY, h:mm:ss a');
        $end_date = Carbon::parse($this->end_date, 'UTC')->isoFormat('Do MMM, YYYY, h:mm:ss a');

        return [
            "id" => $this->id,
            "is_active" => $this->is_active,
            "title" => $this->title,
            "description" => $this->description,
            "start_date" => $start_date,
            "end_date" => $end_date,
            "delivery_points" => DeliveryPointOnFreeDeliveryResource::collection($deliveryPoints),
            "no_of_delivery_points" => $noOfdeliveryPoints
        ];
    }
}
