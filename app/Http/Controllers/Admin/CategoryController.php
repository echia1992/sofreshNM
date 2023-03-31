<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\CategoryFormRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Services\Admin\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class CategoryController extends Controller
{
    
    function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    function createCategory(CategoryFormRequest $request, Category $category){
       $new_category = $this->categoryService->createCategory($request->validated(), $category);
       return Response::createdResponse("Category Created", new CategoryResource($new_category));
    }

    function getAllCategories(Request $request){
        return CategoryResource::collection($this->categoryService->getAllCategories($request)); 
    }


    function getCategory(Category $category){
        return Response::successResponse("Category Found", new CategoryResource($category));
    }

    function updateCategory(UpdateCategoryRequest $request, Category $category){
       try {
            $updated_category = $category->update($request->validated());
            return Response::successResponse("Category Updated", new CategoryResource($category));
       } catch (\Throwable $th) {
        throw $th;
       }
    }
}
