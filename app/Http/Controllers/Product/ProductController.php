<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductFormRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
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
        return Response::createdResponse('New Product Added', new ProductResource($new_product));
    }

    function getAllProducts(){
        $all_products =  $this->productService->getAllProducts();
        if($all_products->isEmpty()){
            return Response::notFoundResponse("Empty Products");
        }
        return Response::successResponse("Products Fetched", ProductResource::collection($all_products));
    }

    function getProduct(Product $product){
        try {
            return new ProductResource($product);
        } catch (\Throwable $th) {
            return Response::serverErrorResponse("Something went wrong");
        }
    }

    function removeProduct(Product $product){
        try {
            $product->delete();
        } catch (\Throwable $th) {
            return Response::serverErrorResponse("Something went wrong");
        }
    }
}
