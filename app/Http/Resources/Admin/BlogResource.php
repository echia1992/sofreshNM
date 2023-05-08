<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $blog_categories = $this->whenLoaded('blogCategories');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'article' => $this->article,
            'slug' => $this->slug,
            'images' => $this->images,
            'is_active' => $this->is_active,
            'meta' => $this->meta,
            'category' => $blog_categories,
        ];
    }
}
