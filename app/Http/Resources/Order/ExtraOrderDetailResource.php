<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Admin\ExtraResource;
use App\Http\Resources\GenericNamedResource;
use Illuminate\Http\Resources\Json\JsonResource;

class ExtraOrderDetailResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $extra = $this->whenLoaded('extra');
        return [
            'id' => $this->id,
            'extra' => ExtraResource::make($extra),
            'extra_cost' => $this->extra_cost,
            'quantity' => $this->quantity,
            'total_amount' => $this->total_amount
        ];
    }
}
