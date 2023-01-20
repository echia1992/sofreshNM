<?php

namespace App\Services\BaseService;

use App\Models\Category;
use App\Models\Extra;
use App\Models\Product;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

abstract class BaseService {

    function __construct(
        Category $category,
        Product $product,
        Extra $extra,
    )
    {
        $this->category = $category;
        $this->product = $product;
        $this->extra = $extra;
    }


    function addProduct($data){
        try {
            DB::transaction(function () use($data) {
                $this->product = $this->product->create(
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

    function addExtra($data)
    {
        try {
            DB::transaction(function () use($data) {
                $this->extra = $this->extra->create(
                    array_merge(
                        $data,
                        ["created_by" => Auth::id()]
                    )
                );
                // $this->extra->categories()->sync($data['category_id']);
                $this->request->whenFilled('product_id', function () use($data) {
                    $this->extra->products()->sync([
                        $data['product_id'] => [
                            "is_active" => $data['is_active'] ?? true,
                            "price" => $data['price'],
                            "discount" => $data['discount'] ?? null,
                            "assigned_by" => Auth::id(),
                            "quantity" => $data['quantity'],
                            "image" => isset($data['image']) ?? $data['image']
                        ]
                    ]);
                    $this->request->whenFilled('store_id', function () use($data) {
                        $this->extra->stores()->sync([
                            $data['store_id'] => [
                                'is_active' => $data['is_active'] ?? true,
                                'price' => $data['price'],
                                'product_id' => $data['product_id'],
                                "assigned_by" => Auth::id(),
                                "image" => isset($data['image']) ?? $data['image']

                            ]
                        ]);
                    });
                });

            });
            return $this->extra;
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