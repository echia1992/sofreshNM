<?php

namespace App\Http\Resources\Admin;

use App\Constants\Constants;
use App\Http\Resources\CategoryResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ProductResource extends JsonResource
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
            "id" => $this->id,
            "name" => $this->name,
            "image" => $this->image,
            "slug" => $this->slug,
            "price" => $this->price,
            "discount" => $this->discount,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "no_of_stores" => $this->when(auth()->user()->role == Constants::ADMIN, 
                $this->whenLoaded('stores', fn() => $this->stores->count())
            ),
            "categories" => $this->whenLoaded('categories', fn() => CategoryResource::collection($this->categories)),
            "stores" => $this->when($request->route()->named('admin.product.store'), $this->stores->map(function($store){
                return [
                    "store_name" => $store->name
                ];
            })),
        ];
    }
}
