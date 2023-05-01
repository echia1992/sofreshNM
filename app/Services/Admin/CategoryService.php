<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Services\BaseService\BaseService;

class CategoryService extends BaseService {

    private $category;
    function __construct()
    {
        $this->category = new Category();
    }

    function createCategory($data, $category): Category{
        try {
            return $this->category->updateOrCreate(
                ['id' => $category?->id],
                $data
            );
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

    function updateCategory($category, array $data): Category {
        try {
            $update_category = $category->update($data);
            return $update_category;
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    
}