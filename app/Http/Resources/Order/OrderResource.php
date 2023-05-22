<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Admin\StoreResource;
use App\Http\Resources\GenericNamedResource;
use App\Http\Resources\Order\OrderDetailResource;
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
    public function toArray($request) {
        $cartService = App::make(CartService::class);
        $user = $this->whenLoaded('user');
        $store = $this->whenLoaded('store');
        $transaction = $this->whenLoaded('transaction');
        $orderDetails = $this->whenLoaded('orderDetails');

        return [
            'id' => $this->id,
            'reference' => $this->reference,
            'user' => GenericNamedResource::make($user),
            'store' => StoreResource::make($store),
            'order_details' => OrderDetailResource::collection($orderDetails),
            // 'carts' => CartResource::collection($cartService->getCartById($this->carts_id)),
            'total_amount' => $this->total_amount,
            'delivery_type' => $this->delivery_type,
            'delivery_fee' => $this->delivery_fee ?? '',
            'delivery_address' => $this->delivery_address,
            'order_status' => $this->order_status,
            'reference' => $this->reference,
            'meta' => $this->meta,
            'transaction' => $transaction,
            'created_at' => $this->created_at,
        ];
    }
}
