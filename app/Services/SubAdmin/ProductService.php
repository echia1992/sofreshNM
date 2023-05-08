<?php

namespace App\Services\SubAdmin;


use App\Services\BaseService\BaseService;

class ProductService extends BaseService {

   
    function authStore(){
        return auth()->user()->store;
    }

    function getProductByStore($status = null){
        try {
            $products = $this->authStore()->products;
            if(!is_null($status)) {
                return collect($products)->where('pivot.is_active', (bool) $status)->all();
            }
            return $products;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateProductToStore($data, $product){
        try {
            $store = $this->authStore();

            $store_product = $store->products()->where('product_id', $product->id)->first();

            if(empty($store_product)) {
                $product->stores()->attach($store->id,
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );
                return $store->products;
            }
            $product->stores()->updateExistingPivot($store->id,
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );
            return $store->products;

        } catch (\Throwable $th) {
            throw $th;
        }
    }

  

}