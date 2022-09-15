<?php

namespace App\Services\Product;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ProductService {

    function __construct(Product $product, Category $category){
        $this->product = $product;
        $this->category = $category;
    }


    function addProduct(array $data){
        try {
            DB::transaction(function () use($data, ) {
                $this->product = $this->product->create($data);
                return $this->product->categories()->attach($data['category_id']);
            });
            return $this->product;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllProducts() {
        try {
            return $this->product->where('is_active', true)
                                    ->orderBy('created_at', 'DESC')->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}