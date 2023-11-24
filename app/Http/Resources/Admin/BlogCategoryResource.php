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
    public function toArray($request) {
        $blogs = $this->whenLoaded('blogs');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'description' => $this->description,
            'images' => $this->images,
            'is_active' => $this->is_active,
            'meta' => $this->meta,
            'blogs' => GenericNamedResource::collection($blogs),
        ];
    }
}
