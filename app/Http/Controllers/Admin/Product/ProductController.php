<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductFormRequest;
use App\Http\Resources\ProductResource;
use App\Services\Product\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ProductController extends Controller
{
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    function addProduct(ProductFormRequest $request){
        $new_product = $this->productService->addProduct($request->validated());
        return new ProductResource($new_product);
        // return Response::createdResponse()
    }

    function getAllProducts(){
        $all_products =  $this->productService->getAllProducts();
        if($all_products->isEmpty()){
            return Response::notFoundResponse("Empty Products");
        }
        return Response::successResponse("Products Fetched", ProductResource::collection($all_products));
    }
}
