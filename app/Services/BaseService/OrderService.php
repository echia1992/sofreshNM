<?php


namespace App\Services\BaseService;
use App\Models\Order;

class OrderService {

    function __construct(Order $order)
    {
        $this->order = $order;
    }


    function updateOrderOrderStatus($order, $data){
        try {
            $order->update([
                "order_status" => $data['order_status']
            ]);
            return $order;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    
}