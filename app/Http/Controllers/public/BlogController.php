<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Http\Resources\Admin\BlogResource;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function index(Request $request){
        $blogs = Blog::where('is_active', true)->latest()->paginate(3);
        return BlogResource::collection($blogs);
    }

    public function show(Blog $blog)
    {
        return BlogResource::make($blog->load('blogCategory:id,title'));
    }

}
