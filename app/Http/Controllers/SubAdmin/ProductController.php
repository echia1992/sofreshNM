<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\AddProductToStoreRequest;
use App\Http\Resources\Admin\ProductResource as AdminProductResource;
use App\Http\Resources\SubAdmin\ProductResource;
use App\Models\Product;
use App\Models\ProductStore;
use App\Services\SubAdmin\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class ProductController extends Controller
{
    private $productService;

    public function __construct(ProductService $productService) {
        $this->productService = $productService;
    }

    public function getStoreProducts(Request $request) {
        $store_products = $this->productService->getProductByStore($request);
        return AdminProductResource::collection($store_products);
    }

    public function updateProductToStore(AddProductToStoreRequest $request, Product $product) {
        $this->productService->updateProductToStore($request->validated(), $product);
        return response()->json([
            "status" => true,
            "messsage" => "Product added to store"
        ]);
    }
}
