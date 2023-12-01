<?php

namespace App\Services\Admin;

use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Support\Arr;

class BlogService
{
    private $blog;

    private $blogCategory;

    public function __construct(
        Blog $blog,
        BlogCategory $blogCategory
    ) {
        $this->blog = $blog;
        $this->blogCategory = $blogCategory;
    }

    public function createBlog($data) {
        try {
            return $this->blog->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createBlogCategory($data) {
        try {
            return $this->blogCategory->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
