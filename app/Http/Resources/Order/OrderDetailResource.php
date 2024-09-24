<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Admin\ProductResource;
use App\Http\Resources\Plan\PlanTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $product = $this->whenLoaded('product');
        $planType = $this->whenLoaded('planType');
        $extras = $this->whenLoaded('extraOrders');
        return [
            'id' => $this->id,
            'product' => ProductResource::make($product),
            'plan_type' => PlanTypeResource::make($planType),
            'product_cost' => $this->product_cost,
            'quantity' => $this->quantity,
            'total_amount' => $this->total_amount,
            'duration' => $this->duration,
            'meta' => $this->meta,
            'delivery_start_date' => $this->delivery_start_date,
            'extras' => ExtraOrderDetailResource::collection($extras)
        ];
    }
}
