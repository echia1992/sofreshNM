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
            return $this->blog->updateOrCreate(
                ['title' => $data['title']],
                Arr::except($data, 'title')
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createBlogCategory($data) {
        try {
            return $this->blogCategory->updateOrCreate(
                ['title' => $data['title']],
                Arr::except($data, 'title')
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
