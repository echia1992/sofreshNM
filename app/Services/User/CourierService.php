<?php


namespace App\Services\User;

use App\Models\Courier;


class CourierService {

    function __construct(Courier $courier)
    {
        $this->courier = $courier;
    }

    function createCourier($data){
        try {
            return $this->courier->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
    
}