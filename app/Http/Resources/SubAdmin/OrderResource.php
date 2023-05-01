<?php

namespace App\Http\Resources\SubAdmin;

use App\Http\Resources\GenericNamedResource;
use App\Http\Resources\User\CartResource;
use App\Services\User\CartService;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\App;

class OrderResource extends JsonResource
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
            "reference" => $this->reference,
            "user" => $this->whenLoaded('users', GenericNamedResource::make($this->users)),
            "store" => $this->whenLoaded('stores', $this->stores->name),
            "carts" => CartResource::collection($cartService->getCartById($this->carts_id)),
            "total_amount" => $this->total_amount,
            "delivery_type" => $this->delivery_type,
            "delivery_fee" => $this->when($this->delivery_type == "order", $this->delivery_fee), 
            "payment_status" => $this->payment_status,
            "order_status" => $this->order_status,
            "payment_status" => $this->payment_status,
            "reference" => $this->reference,
            // "courier" => $this->when($this->delivery_type == "order", $this->courier),
            "transaction" => $this->whenLoaded("transaction", $this->transaction),
            "meta" => $this->meta,
            "created_at" => $this->created_at->diffForHumans()
        ];
    }

}
