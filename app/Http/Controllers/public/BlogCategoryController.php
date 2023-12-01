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
    public function __invoke(Request $request)
    {
     
        $blog_categories = BlogCategory::with('blogs')->paginateData($request);
        return BlogCategoryResource::collection($blog_categories);
    }
}
