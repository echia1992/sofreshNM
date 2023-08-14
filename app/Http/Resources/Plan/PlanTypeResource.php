<?php

namespace App\Http\Resources\Plan;

use App\Http\Resources\Admin\ReviewResource;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanTypeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request) {
        $plan = $this->whenLoaded('plan');
        $reviews_count = $this->whenCounted('reviews');
        $reviews = $this->whenLoaded('reviews');

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'duration' => $this->duration,
            'image' => $this->image,
            'is_active' => $this->is_active,
            'plan' => PlanResource::make($plan),
            'review_count' => $reviews_count,
            'reviews' => ReviewResource::collection($reviews)
        ];
    }
}
