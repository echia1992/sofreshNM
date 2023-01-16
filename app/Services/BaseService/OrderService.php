<?php


namespace App\Services\BaseService;
use App\Models\CheckOut;

class OrderService {

    function __construct(CheckOut $check_out)
    {
        $this->check_out = $check_out;
    }


    function updateCheckoutOrderStatus($check_out, $data){
        try {
            $check_out->update([
                "order_status" => $data['order_status']
            ]);
            return $check_out;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    
}