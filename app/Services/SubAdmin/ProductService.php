<?php

namespace App\Services\SubAdmin;

use App\Models\Category;
use App\Models\Product;
use App\Services\Admin\ProductService as AdminProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProductService {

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
            $store_id = $this->authStore()->id;
            $product->stores()->sync([ 
                $store_id => 
                array_merge($data, ['assigned_by' => auth()->user()->id])
            ]);
            return $this->authStore()->products;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

  

}