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

    public function getAllStores(): Store{
        try {
            return $this->store->where('is_active', true) ->orderBy('created_at', 'DESC')->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getSingleStore($slug): Store{
        try {
            return $this->store->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateStore($slug, $data): Store{
        try {
            $store = $this->store->where('slug', $slug)->first();
            $store->update($data);
            return $store;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}