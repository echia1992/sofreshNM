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
    public function toArray($request) {
        $blogCategory = $this->whenLoaded('blogCategory');

        return [
            'id' => $this->id,
            'title' => $this->title,
            'article' => $this->article,
            'slug' => $this->slug,
            'images' => $this->images,
            'is_active' => $this->is_active,
            'meta' => $this->meta,
            'created_at' => $this->created_at->isoFormat('DD, MMMM Y'),
            'category' => BlogCategoryResource::make($blogCategory),
        ];
    }
}
