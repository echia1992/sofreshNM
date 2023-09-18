<?php

namespace App\Http\Resources\Admin;

use App\Constants\Constants;
use App\Enums\ReviewTypeEnum;
use App\Http\Resources\Plan\PlanTypeResource;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class ReviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $user = $this->whenLoaded('user');

        $product = $this->whenLoaded('product');
        $store = $this->whenLoaded('store');
        $planType = $this->whenLoaded('planType');


        return [
            'id' => $this->id,
            'user' => $user,
            'product' => $product,
            'store' => $store,
            'plan_type' => $planType,
            'comment' => $this->comment,
            'star_no' => $this->star_no,
            'review_status' => $this->when(!$request->routeIs('public.products'), ReviewTypeEnum::from($this->review_status->value)),
            'is_active' => $this->is_active
        ];
    }
}
