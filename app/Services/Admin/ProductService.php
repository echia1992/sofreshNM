<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Product;
use App\Services\BaseService\BaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProductService extends BaseService {

    function __construct(
        Product $product, 
        Category $category, 
        Request $request,
        StoreService $storeService,
    )
    {
        $this->product = $product;
        $this->category = $category;
        $this->request = $request;
        $this->storeService = $storeService;
    }

    function updateProductToStore($product, $data){
        try {
            $store = $product->stores()->where('store_id', $data['store_id'])->first();
            if(empty($store)) {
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

    function getProductById($id){
        try {
          return $this->product->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}