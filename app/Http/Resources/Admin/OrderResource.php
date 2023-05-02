<?php

namespace App\Http\Resources\Admin;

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
        $users = $this->whenLoaded('users');
        $store = $this->whenLoaded('store');
        $transaction = $this->whenLoaded('transaction');
        return [
            "id" => $this->id, 
            "reference" => $this->reference,
            "user" => GenericNamedResource::make($users),
            "store" => $store,
            "carts" => CartResource::collection($cartService->getCartById($this->carts_id)),
            "total_amount" => $this->total_amount,
            "delivery_type" => $this->delivery_type,
            "delivery_fee" => $this->delivery_fee ?? '', 
            "delivery_address" => $this->delivery_address,                 
            // "payment_status" => $this->payment_status,
            "order_status" => $this->order_status,
            "reference" => $this->reference,
            "meta" => $this->meta,
            // "courier" => $this->when($this->delivery_type == "delivery", $this->courier),
            "transaction" => $transaction,
            "created_at" => $this->created_at->diffForHumans(),
        ];
    }
}
