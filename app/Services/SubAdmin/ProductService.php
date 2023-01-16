<?php

namespace App\Services\SubAdmin;

use App\Models\Category;
use App\Models\Product;
use App\Services\BaseService\BaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService extends BaseService {

    function __construct(Product $product, Category $category, Request $request){
        $this->product = $product;
        $this->category = $category;
        $this->request = $request;
    }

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