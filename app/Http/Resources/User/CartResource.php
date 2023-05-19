<?php

namespace App\Http\Resources\User;

use App\Http\Resources\GenericNamedResource;
use App\Services\Admin\ExtraService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\MissingValue;

class CartResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        $orderDetailExtras = $this->whenLoaded('orderDetailExtras');
        return [
            'id' => $this->id,
            'product_cost' => $this->product_cost,
            'quantity' => $this->quantity,
            'total_amount' => $this->total_amount,
            'product' => $this->when($this->product_id, GenericNamedResource::make($this->product), new MissingValue()),
            'plan_type' => $this->when($this->plan_type_id, $this->planType, new MissingValue()),
            'meta' => $this->when($this->meta, $this->meta, new MissingValue()),
            'extras' =>  $orderDetailExtras
            // 'store' => $this->when($this->store, $this->store->name, new MissingValue()),
            // 'store_product' => $this->when(
            //     $this->store_id,
            //     $this->store->getActiveProducts->where(
            //         'pivot.product_id',
            //         $this->product_id
            //     )->pluck('pivot'),
            //     new MissingValue()
            // ),
            // 'store_meal_plan' => $this->when(
            //     $this->store_id,
            //     $this->store->getActiveMealPlans->where(
            //         'pivot.meal_plan_id',
            //         $this->meal_plan_id
            //     )->pluck('pivot'),
            //     new MissingValue()
            // ),
        ];
    }

}
