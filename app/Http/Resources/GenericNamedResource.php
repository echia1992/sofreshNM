<?php

namespace App\Http\Resources;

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
    public function toArray($request)
    {
        return [
            "id" => $this->id,
            "name" => $this->when($this->name, $this->name, new MissingValue()),
            "slug" => $this->when($this->slug, $this->slug, new MissingValue()),
            "email" => $this->when($this->email, $this->email),
            "is_active" => $this->when($this->is_active, $this->active),
            "price" => $this->when($this->price, $this->price),
            "discount" => $this->when($this->is_active, $this->active),
            "image" => $this->when($this->discount, $this->discount),
            "meta" => $this->when($this->meta, $this->meta),
        ];
    }
}
