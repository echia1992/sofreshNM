<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryFormRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Support\Facades\Response;

class CategoryController extends Controller
{
    
    function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    function createCategory(CategoryFormRequest $request){
       $new_category = $this->categoryService->createCategory($request->validated());
       return Response::createdResponse("Category Created", new CategoryResource($new_category));
    }

    function getAllCategories(){
        $all_categories =  $this->categoryService->getAllCategories();
        if($all_categories->isEmpty()){
            return Response::notFoundResponse("Empty Categories");
        }
        return Response::successResponse("Categories", CategoryResource::collection($all_categories));
    }

    function getCategory(Category $category){
        return Response::successResponse("Category Found", new CategoryResource($category));
    }

    function updateCategory(UpdateCategoryRequest $request, $slug){
        $category = $this->categoryService->updateCategory($slug, $request->validated());
        return $category;
    }
}
