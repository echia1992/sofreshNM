<?php

namespace App\Services\BaseService;

use App\Models\Category;
use App\Models\Product;

abstract class BaseService {

    function __construct(
        Category $category,
        Product $product
    )
    {
        $this->category = $category;
        $this->product = $product;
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