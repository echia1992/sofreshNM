<?php

namespace App\Services\BaseService;

use App\Models\Category;
use App\Models\Extra;
use App\Models\Product;
use App\Services\Admin\StoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BaseService
{
    protected $category;

    protected $product;

    protected $extra;

    protected $storeService;

    public function __construct(
        Category $category,
        Product $product,
        Extra $extra,
        StoreService $storeService

    ) {
        $this->category = $category;
        $this->product = $product;
        $this->extra = $extra;
        $this->storeService = $storeService;
    }

    public function addProduct(Request $request) {
        try {
            $data = $request->validated();
            $product = DB::transaction(function () use ($data, $request) {
                $product = $this->product->create(
                    array_merge(
                        $data,
                        ['created_by' => Auth::id()]
                    )
                );

                $product->categories()->sync($data['category_id']);
                $request->whenFilled('store_id', function ($input) use ($data, $product) {
                    $product->stores()->sync([
                        $data['store_id'] => [
                            'is_active' => $data['is_active'] ?? true,
                            'price' => $data['price'],
                            'discount' => $data['discount'],
                            'assigned_by' => Auth::id(),
                            'quantity' => $data['quantity'],
                            'image' => $data['image'],
                        ],
                    ]);
                });

                $request->whenFilled('extra_id', function () use ($data, $product) {
                    $product->extras()->syncWithPivotValues($data['extra_id'], ['assigned_by' => Auth::id()]);
                });

                return $product;
            });

            return $product;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addExtra($data) {
        try {
            $this->extra = $this->extra->create(
                array_merge(
                    $data,
                    ['created_by' => Auth::id()]
                )
            );

            return $this->extra;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getAllCategories($request) {
        try {
            return $this->category->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getAllProducts($request) {
        try {
            return $this->product->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getProductById($id) {
        try {
            return $this->product->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
