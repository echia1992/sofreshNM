<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\BlogCategoryResource;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $blog_categories = BlogCategory::with(['blogs' => function($q){
            $q->latest()->limit(4);
        }])->paginateData($request);
        return BlogCategoryResource::collection($blog_categories);
    }


    function show(BlogCategory $blogCategory){
        return BlogCategoryResource::make($blogCategory->load('blogs'));
    }

}
