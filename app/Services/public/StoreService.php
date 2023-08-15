<?php

namespace App\Services\public;

use App\Models\Store;

class StoreService
{
    private $store;

    public function __construct(Store $store) {
       $this->store = $store;
    }

    public function getAllActiveStore() {
        try {
            return $this->store->select(['id', 'name', 'slug', 'address'])
                ->where('is_active', true)
                ->whereNotNull('sub_admin')
                ->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getStoreBySlug($slug) {
        try {
            return $this->store->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    
}
