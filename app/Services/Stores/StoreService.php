<?php

namespace App\Services\Stores;

use App\Models\Store;

class StoreService {

    public function __construct(Store $store)
    {
        $this->store = $store;
    }

    public function createStore(array $data): Store{
        try {
            $store  = $this->store->create($data);
            return $store;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getAllStores(){
        try {
            return $this->store->where('is_active', true)->orderBy('created_at', 'DESC')->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateStore($store, $data): Store {
        try {
            $store->update($data);
            return $store;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}