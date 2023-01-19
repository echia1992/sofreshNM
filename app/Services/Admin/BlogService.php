<?php

namespace App\Services\Admin;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Support\Arr;

class BlogService {

    function __construct(
        Blog $blog,
        BlogCategory $blogCategory
    )
    {
        $this->blog = $blog;
        $this->blogCategory = $blogCategory;
    }

    function createBlog($data){
        try {
            return $this->blog->updateOrCreate(
                ['name' => $data['name']],
                Arr::except($data, 'name')
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function createBlogCategory($data){
        try {
            return $this->blogCategory->updateOrCreate(
                ['name' => $data['name']],
                Arr::except($data, 'name')
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}