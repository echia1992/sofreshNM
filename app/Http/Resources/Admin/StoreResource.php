<?php

namespace App\Http\Resources\Admin;

use App\Http\Resources\Plan\PlanTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;

class StoreResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        $sub_admin = $this->whenLoaded('user');

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'store_name' => $this->name,
            'email' => $this->email,
            'phone_no' => $this->phone_no,
            'image' => $this->image,
            'delivery_status' => $this->delivery_status,
            'is_active' => $this->is_active,
            'sub_admin' => $sub_admin,
            // "longitude" => $this->longitude,
            // "latitude" => $this->latitude,
            'store_map_url' => $this->store_map_url,
            'address' => $this->address,
            // "no_of_products" => $this->whenLoaded('products', $this->products->count()),
            // "no_of_plans" => $this->whenLoaded("planTypes", $this->planTypes->count()),
            // "products" => $this->when(!$request->routeIs('admin.all.stores'),
            //                 $this->whenLoaded('products', fn() => GenericPivotResource::collection($this->products))),
            // "planType" => $this->when(!$request->routeIs('admin.all.stores'),
            //                 $this->whenLoaded('planTypes', fn() => PlanTypeResource::collection($this->planTypes)))
        ];
    }
}
