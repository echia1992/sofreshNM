<?php

namespace App\Http\Resources\Admin;

use App\Constants\Constants;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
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
            "role" => $this->role,
            "is_active" => $this->is_active,
            "store" => $this->store->name,
            "meta" => $this->meta
        ];
    }
}
