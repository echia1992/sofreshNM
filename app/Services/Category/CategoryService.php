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

    function getCategory($slug): Category {
        try {
            return $this->category->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateCategory(string $slug, array $data): Category {
        try {
            $category = $this->category->where('slug', $slug)->first();
            $category->update($data);
            return $category;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}