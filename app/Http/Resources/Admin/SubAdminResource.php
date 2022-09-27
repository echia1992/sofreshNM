<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class SubAdminResource extends JsonResource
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
            "phone_no" => $this->phone_no,
            "email" => $this->email,
            "store" => $this->whenLoaded('store', fn() => new StoreResource($this->store)),
            "meta" => $this->meta ?? ""
        ];
    }
}
