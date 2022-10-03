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

    function __construct(Product $product, Category $category, Request $request){
        $this->product = $product;
        $this->category = $category;
        $this->request = $request;
    }

    function addProduct($data){
        try {
            DB::transaction(function () use($data) {
                $this->product = $this->product->updateOrcreate(
                    ['name' => $data['name']],
                    array_merge(
                        Arr::except($data, $data['name']),
                        ["created_by" => Auth::id()]
                    )
                );
                $this->product->categories()->sync($data['category_id']);
                $this->request->whenFilled('store_id', function ($input) use($data) {
                    $this->product->stores()->sync([
                        $data['store_id']  => [
                            "is_active" => $data['is_active'] ?? true,
                            "price" => $data['price'],
                            "discount" => $data['discount'],
                            "assigned_by" => Auth::id()
                        ]
                    ]);
                });
            });
            return $this->product;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateProductToStore($product, $data){
        try {
            $store = $product->stores()->where('store_id', $data['store_id'])->first();
            if(empty($store)) {
                $product->stores()->attach($data['store_id'],
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );
                return $product->stores;
            }
            $product->stores()->updateExistingPivot($data['store_id'],
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );
            return $product->stores;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}