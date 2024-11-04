<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blog\BlogCategoryFormRequest;
use App\Http\Requests\Admin\Blog\BlogFormRequest;
use App\Http\Resources\Admin\BlogCategoryResource;
use App\Http\Resources\Admin\BlogResource;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Services\Admin\BlogService;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    private $blogService;
    
    public function __construct(
        BlogService $blogService
    ) {
        $this->blogService = $blogService;
    }

    public function createBlogCategory(BlogCategoryFormRequest $request) {
        $new_blog_category = $this->blogService->createBlogCategory($request->validated());
        return response()->json([
            "status" => true,
            "message" => "Blog Category Created"
        ]);
    }

    public function updateBlogCategory(BlogCategory $blogCategory, BlogCategoryFormRequest $request) {
        $blogCategory->update($request->validated());
        return response()->json([
            "status" => true,
            "message" => "Blog Category Updated"
        ]);
    }

    public function showBlogCategory(BlogCategory $blogCategory) {
        return BlogCategoryResource::make($blogCategory);
        
    }

    public function createBlog(BlogFormRequest $request) {
        $new_blog = $this->blogService->createBlog($request->validated());
        return response()->json([
            "status" => true,
            "message" => "Blog Article Created"
        ]);
    }

    public function allBlogCategories(Request $request) {
        $blog_categories = BlogCategory::PaginateData($request);
        return BlogCategoryResource::collection($blog_categories);
    }

    public function allBlogs(Request $request) {
        $blogs = Blog::with('blogCategory:id,title')->latest()->paginate(10);
        return BlogResource::collection($blogs);
    }


    public function show(Blog $blog)
    {
        return BlogResource::make($blog->load('blogCategory:id,title'));
    }

    public function update(BlogFormRequest $request, Blog $blog) {
        $blog->update($request->validated());
        return response()->json([
            "status" => true,
            "message" => "Blog Article Updated"
        ]);
    }


}
