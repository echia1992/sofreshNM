<?php

namespace App\Services\BaseService;

use App\Mail\OrderStoreChangeMail;
use Illuminate\Support\Facades\Mail;

class OrderService
{
    public function updateOrderOrderStatus($order, $data)
    {
        try {
            $order->update($data);
            Mail::to($order->user->email)->later(now()->addSecond(10), new OrderStoreChangeMail($order->store, $order->user));

            return $order;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
