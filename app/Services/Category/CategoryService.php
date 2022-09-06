<?php

namespace App\Services\Category;

use App\Models\Category;

class CategoryService {

    function __construct(Category $category)
    {
        $this->category = $category;
    }


    function createCategory($data): Category{
        try {
            return $this->category->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllCategories() {
        try {
            return $this->category->where('is_active', true)
                                    ->orderBy('created_at', 'DESC')->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getCategory($slug) {
        try {
            return $this->category->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}