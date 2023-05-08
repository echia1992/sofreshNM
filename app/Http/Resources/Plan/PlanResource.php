<?php

namespace App\Http\Resources\Plan;

use App\Http\Resources\GenericNamedResource;
use App\Models\PlanType;
use Illuminate\Http\Resources\Json\JsonResource;

class PlanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $planTypes = $this->whenLoaded('planTypes');
        return [
            "id" => $this->id,
            "name" => $this->name,
            "email" => $this->email,
            "slug" => $this->slug,
            "description" => $this->description,
            "image" => $this->image,
            "is_active" => $this->is_active,
            "no_of_plan_types" => $this->whenCounted("planTypes", $this->plan_types_count),
            "plan_types" => PlanTypeResource::collection($planTypes) 
        ];
    }
}
