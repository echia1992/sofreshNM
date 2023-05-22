<?php

namespace App\Http\Resources\Order;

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
            'product' => $product,
            'plan_type' => $planType,
            'product_cost' => $this->product_cost,
            'quantity' => $this->quantity,
            'total_amount' => $this->total_amount,
            'extras' => ExtraOrderDetailResource::collection($extras)
        ];
    }
}
