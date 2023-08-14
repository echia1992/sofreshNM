<?php

namespace App\Http\Resources;

use App\Http\Resources\Admin\ReviewResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Http\Resources\MissingValue;

class GenericNamedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        return [
            'id' => $this->id,
            'name' => $this->when($this->name, $this->name, new MissingValue()),
            'phone_no' => $this->when($this->phone_no, $this->phone_no, new MissingValue()),
            'address' => $this->when($this->address, $this->address, new MissingValue()),
            'article' => $this->when($this->article, $this->article, new MissingValue()),
            'description' => $this->when($this->description, $this->description),
            'slug' => $this->when($this->slug, $this->slug, new MissingValue()),
            'email' => $this->when($this->email, $this->email),
            'is_active' => $this->when($this->is_active, $this->is_active),
            'price' => $this->when($this->price, $this->price),
            'discount' => $this->when($this->discount, $this->discount),
            'image' => $this->when($this->image, $this->image),
            'meta' => $this->when($this->meta, $this->meta),
            'extras' => $this->when($request->routeIs('public.products'), GenericNamedResource::collection($this->whenLoaded('getActiveExtraProduct', $this->getActiveExtraProduct))),
            'categories' => $this->when($request->routeIs('public.products'), GenericNamedResource::collection($this->whenLoaded('categories', $this->categories))),
            'reviews' => $this->when($request->routeIs('public.products'), ReviewResource::collection($this->whenLoaded('reviews', $this->reviews))),

        ];
    }
}
