<?php

namespace App\Services\SubAdmin;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class StoreService {

    private $store;
    private $request;
    public function __construct()
    {
        $this->store = new Store();
        $this->request = new Request();
    }

    function authStore(){
        return auth()->user()->store;
    }

    function updateProductToStore($store, $product, $data){
        try {
            $store_id = $this->authStore()->id;
            $product->stores()->sync([ 
                $store_id => 
                array_merge($data, ['assigned_by' => auth()->user()->id])
            ]);
            return $this->authStore();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function viewOrders(){
        try {
            return $this->authStore()->Orders;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

  

}