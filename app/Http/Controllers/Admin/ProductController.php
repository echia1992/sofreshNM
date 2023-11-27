<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\AddProductToStoreRequest;
use App\Http\Requests\Product\ProductFormRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\Admin\GenericPivotResource;
use App\Http\Resources\Admin\ProductResource as AdminProductResource;
use App\Http\Resources\SubAdmin\ProductResource as SubAdminProductResource;
use App\Models\Category;
use App\Models\CategoryProduct;
use App\Models\Product;
use App\Services\Admin\ProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ProductController extends Controller
{
    private $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function createProduct(ProductFormRequest $request, Product $product)
    {
        $new_product = $this->productService->addProduct($request, $product);

        return Response::createdResponse('New Product Added', new AdminProductResource($new_product));
    }

    public function getAllProducts(Request $request)
    {

        if (request()->user()->isAdmin()) {
            return AdminProductResource::collection(Product::with('categories:id,name')->withCount('reviews')->paginateData($request));
        }

        if (request()->user()->isSubAdmin()) {
            $store = auth()->user()->store;
            $products = DB::select(
                "SELECT products.name, products.slug, products.image, products.price, products.is_active, 
                        product_store.is_active as is_available
                FROM 
                    products LEFT JOIN product_store 
                ON 
                    products.id = product_store.product_id AND product_store.store_id = ?",
                [$store->id]
            );

            return SubAdminProductResource::collection($products);
        }
    }

    public function getProduct(Product $product)
    {
        try {
            return new AdminProductResource($product->load(['reviews', 'categories:id,name']));
        } catch (\Throwable $th) {
            return Response::serverErrorResponse('Something went wrong');
        }
    }

    public function updateProduct(UpdateProductRequest $request, Product $product)
    {
        try {
            $data = $request->validated();
            $product->update($data);
           if($request->category_id){
                $categoryProduct = CategoryProduct::where('product_id', $product->id)
                            ->where('category_id', $request->category_id)
                            ->first();
                if($categoryProduct){
                    $categoryProduct->update([
                        'product_id' => $product->id,
                        'category_id' => $request->category_id
                    ]);
                }
                $product->categories()->sync($request->category_id);
           }

            return Response::successResponse('Product Updated', new AdminProductResource($product));
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateProductToStore(Product $product, AddProductToStoreRequest $request)
    {
        $updated_store = $this->productService->updateProductToStore(
            $product,
            $request->validated()
        );

        return Response::successResponse('Product Updated To Store', GenericPivotResource::collection($updated_store));
    }

    public function getProductExtras(Product $product)
    {
        return GenericPivotResource::collection($product->getActiveExtraProduct);
    }
}
