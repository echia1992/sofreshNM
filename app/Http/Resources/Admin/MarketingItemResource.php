<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class MarketingItemResource extends JsonResource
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
            'id' => $this->id,
            'slug' => $this->slug,
            'heading' => $this->name,
            'caption' => $this->caption,
            'link' => $this->link,
             'image' => $this->image,
            'is_active' => $this->is_active,
            'meta' => $this->meta  
        ];
    }
}
