<?php

namespace App\Http\Resources\Admin;

use App\Constants\Constants;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\GenericNamedResource;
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
        $categories = $this->whenLoaded('categories');
        return [
            "id" => $this->id,
            "name" => $this->name,
            "description" => $this->when($this->description, $this->description),
            "image" => $this->image,
            "slug" => $this->slug,
            "price" => $this->price,
            "discount" => $this->discount,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "categories" => CategoryResource::collection($categories),
        ];
    }
}
