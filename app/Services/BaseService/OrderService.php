<?php


namespace App\Services\BaseService;
use App\Models\Order;

class OrderService {

    private $order;
    function __construct()
    {
        $this->order = new Order();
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