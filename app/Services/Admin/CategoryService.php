<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Services\BaseService\BaseService;

class CategoryService extends BaseService
{
    public function __construct()
    {
        parent::__construct();
    }

    public function createCategory($data, $category): Category
    {
        try {
            return $this->category->updateOrCreate(
                ['id' => $category?->id],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCategory($slug): Category
    {
        try {
            return $this->category->where('slug', $slug)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateCategory($category, array $data): Category
    {
        try {
            $update_category = $category->update($data);

            return $update_category;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
