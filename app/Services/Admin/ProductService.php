<?php

namespace App\Services\Admin;

use App\Models\Product;
use App\Services\BaseService\BaseService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductService extends BaseService
{
    public function updateProductToStore($product, $data) {
        try {
            $store = $product->stores()->where('store_id', $data['store_id'])->first();
            if (empty($store)) {
                $product->stores()->attach($data['store_id'],
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );
                $store = $this->storeService->getStoreById($data['store_id']);

                return $store->products;
            }
            $product->stores()->updateExistingPivot($data['store_id'],
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );

            return $store->products;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
