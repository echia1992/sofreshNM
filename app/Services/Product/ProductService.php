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
                $this->product = $this->product->updateOrcreate(
                    ['name' => $data['name']],
                    [
                        "image" => $data['image'],
                        "price" => $data['price'],
                        "promo_price" => $data['promo_price']
                    ],
                );
                $this->product->categories()->sync($data['category_id']);
                $this->product->stores()->sync($data['store_id']);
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

    function updateProduct($product, $data){
        try {
            return $product->update($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}