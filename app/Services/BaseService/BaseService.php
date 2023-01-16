<?php

namespace App\Services\BaseService;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class BaseService {

    function __construct(
        Category $category,
        Product $product,
    )
    {
        $this->category = $category;
        $this->product = $product;
    }


    function addProduct($data, $product){
        try {
            DB::transaction(function () use($data, $product) {
                $this->product = $this->product->updateOrCreate(
                    ["id" => $product->id],
                    array_merge(
                        $data,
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
                            "assigned_by" => Auth::id(),
                            "quantity" => $data['quantity'],
                            "image" => $data['image']
                        ]
                    ]);
                });
            });
            return $this->product;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllCategories($request){
        try {
            return $this->category->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllProducts($request){
        try {
            return $this->products->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}