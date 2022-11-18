<?php

namespace App\Http\Resources\SubAdmin;

use App\Http\Resources\GenericNamedResource;
use App\Http\Resources\User\CartResource;
use App\Services\User\CartService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class CheckOutResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $cartService = App::make(CartService::class);
        return [
            "id" => $this->id,
            "user" => $this->whenLoaded('users', GenericNamedResource::make($this->users)),
            "carts" => CartResource::collection($cartService->getCartById($this->carts_id)),
            "courier" => $this->when($this->courier, $this->courier),
            "total_amount" => $this->total_amount,
            "delivery_type" => $this->delivery_type,
            "delivery_fee" => $this->delivery_fee,
            "status" => $this->status,
            "reference" => $this->reference,
            "courier" => $this->when($this->delivery_type == "order", $this->courier),
            "transaction" => $this->whenLoaded("transaction", $this->transaction),
            "meta" => $this->meta,
            "created_at" => $this->created_at->diffForHumans()
        ];
    }

}
