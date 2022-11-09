<?php

namespace App\Http\Resources\Admin;

use App\Http\Resources\GenericNamedResource;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogCategoryResource extends JsonResource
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
            "slug" => $this->slug,
            "images" => $this->images,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "blogs" => $this->whenLoaded('blogs', GenericNamedResource::collection($this->blogs)),
        ];
    }
}
