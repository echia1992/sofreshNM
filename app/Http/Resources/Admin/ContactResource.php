<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Resources\Json\JsonResource;

class ContactResource extends JsonResource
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
            'social_media_address' => $this->social_media_address,
            'main_address' => $this->main_address,
            'main_phone' => $this->main_phone,
            'contact_us_email_address' => $this->contact_us_email_address,
            'inquiry_email_address' => $this->inquiry_email_address,
            'is_active' => $this->is_active,
        ];
    }
}
