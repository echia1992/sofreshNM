<?php

namespace App\Services\Admin;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreService
{
    private $store;

    private $request;

    public function __construct(
        Store $store,

    ) {
        $this->store = $store;
        $this->request = new Request;
    }

    public function createStore(array $data, $store): Store {
        try {
            $store = $this->store->updateOrCreate(
                [
                    'id' => $store?->id,
                ],
                $data
            );

            return $store;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getAllStores() {
        try {
            return $this->store->with('user')->paginateData($this->request);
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

    public function getStoreById($id) {
        try {
            return $this->store->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
