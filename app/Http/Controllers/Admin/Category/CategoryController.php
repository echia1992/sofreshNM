<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryFormRequest;
use App\Http\Resources\CategoryResource;
use App\Services\Category\CategoryService;
use Illuminate\Http\Request;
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

    function getCategory($slug){
        $category = $this->categoryService->getCategory($slug);
        if(is_null($category)) {
            return Response::notFoundResponse("No Category With this Info");
        }
        return Response::successResponse("Category Found", new CategoryResource($category));
    }
}
