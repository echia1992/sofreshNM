<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductFormRequest;
use App\Http\Requests\Product\AddProductToStoreRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\Admin\GenericPivotResource;
use App\Http\Resources\Admin\ProductResource;
use App\Models\Product;
use App\Models\Store;
use App\Services\Admin\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    function createProduct(ProductFormRequest $request, Product $product){
        $new_product = $this->productService->addProduct($request->validated(), $product);
        return Response::createdResponse('New Product Added', new ProductResource($new_product));
    }

    function getAllProducts(Request $request){
        return ProductResource::collection(Product::paginateData($request));
    }

    function getProduct(Product $product){
        try {
            return new ProductResource($product);
        } catch (\Throwable $th) {
            return Response::serverErrorResponse("Something went wrong");
        }
    }

    function updateProduct(UpdateProductRequest $request, Product $product){
        try {
            $updated_product = $product->update($request->validated());
            return Response::successResponse("Product Updated", new ProductResource($product));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateProductToStore(Product $product, AddProductToStoreRequest $request){
        $updated_store = $this->productService->updateProductToStore(
            $product, 
            $request->validated()
        );
        return Response::successResponse("Product Updated To Store", GenericPivotResource::collection($updated_store));
    }


    function getProductExtras(Product $product){
        return GenericPivotResource::collection($product->getActiveExtraProduct);
    }

}
