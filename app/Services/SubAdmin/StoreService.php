<?php

namespace App\Services\SubAdmin;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreService
{
    private $store;

    private $request;

    public function __construct(Store $store) {
        $this->store = $store;
        $this->request = new Request();
    }

    public function authStore() {
        return auth()->user()->store;
    }

    public function updateProductToStore($store, $product, $data) {
        try {
            $store_id = $this->authStore()->id;
            $product->stores()->sync([
                $store_id => array_merge($data, ['assigned_by' => auth()->user()->id]),
            ]);

            return $this->authStore();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function viewOrders() {
        try {
            return $this->authStore()->orders->load(['user', 'store', 'transaction']);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
