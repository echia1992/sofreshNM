<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\AddProductToStoreRequest;
use App\Http\Requests\Product\ProductFormRequest;
use App\Http\Resources\Admin\ProductResource as AdminProductResource;
use App\Http\Resources\SubAdmin\ProductResource;
use App\Models\Product;
use App\Models\Store;
use App\Services\SubAdmin\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function __construct(ProductService $productService){
        $this->productService = $productService;
    }

    function getStoreProducts(Request $request){
        $store_products = $this->productService->getProductByStore($request->boolean('is_active'));
        return ProductResource::collection($store_products);
    }

    function updateProductToStore(AddProductToStoreRequest $request, Product $product){
        $update_product_to_store = $this->productService->updateProductToStore($request->validated(), $product);
        return Response::successResponse(
            "Product Updated",
            ProductResource::collection($update_product_to_store)
        );
    }

    




    
    
}
