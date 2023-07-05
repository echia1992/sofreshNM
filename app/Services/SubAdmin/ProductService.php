<?php

namespace App\Services\SubAdmin;

use App\Services\BaseService\BaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ProductService extends BaseService
{
    public function authStore() {
        return auth()->user()->store;
    }

    public function getProductByStore(Request $request) {
        try {
            $products = $this->authStore()->products();

            if($request->has('is_active')){
                return $products->wherePivot('is_active', $request->boolean('is_active'))->paginate(10);
            }

            return $products->paginate(10);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateProductToStore($data, $product) {
        try {
            $store = $this->authStore();

            $store_product = $store->products()->where('product_id', $product->id)->first();

            if (empty($store_product)) {
                $product->stores()->attach($store->id,
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );

                return $store->products;
            }
            
            return $product->stores()->updateExistingPivot($store->id,
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );

            
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
