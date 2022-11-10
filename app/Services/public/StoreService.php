<?php

namespace App\Services\public;

use App\Models\Store;

class StoreService {

    function __construct(Store $store)
    {
        $this->store = $store;
    }

    function getAllActiveStore(){
        try {
            return $this->store->select(['name', 'slug', 'id'])->where('is_active', true)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getStoreBySlug($slug){
        try {
            return $this->store->with('getActiveProducts')->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}