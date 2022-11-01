<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MealPlanTypeResource extends JsonResource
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
            "description" => $this->description,
            "slug" => $this->slug,
            "is_active" => $this->is_active,
            "meta" => $this->meta,
            "no_of_meal_plans" => $this->whenLoaded("mealPlans", $this->mealPlans->count()),
            "meal_plans" => $this->whenLoaded("mealPlans", GenericNamedResource::collection($this->mealPlans))
        ];
    }
}
