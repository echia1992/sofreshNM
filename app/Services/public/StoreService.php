<?php

namespace App\Services\public;

use App\Models\Store;

class StoreService
{
    private $store;

    public function __construct()
    {
        $this->store = new Store();
    }

    public function getAllActiveStore()
    {
        try {
            return $this->store->select(['name', 'slug', 'id'])
                ->where('is_active', true)
                ->whereNotNull('sub_admin')
                ->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getStoreBySlug($slug)
    {
        try {
            return $this->store->with('getActiveProducts')->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
