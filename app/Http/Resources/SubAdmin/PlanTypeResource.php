<?php

namespace App\Http\Resources\SubAdmin;

use Illuminate\Http\Resources\Json\JsonResource;

class PlanTypeResource extends JsonResource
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
            "plan" => ["name" => $this->plan_name],
            "name" => $this->name,
            "image" => json_decode($this->image),
            "slug" => $this->slug,
            "duration" => json_decode($this->duration),
            "description" => $this->description,
            "is_active" => $this->is_active,
            "is_available" => $this->is_available == null || false ? false : true
        ];
    }
}
