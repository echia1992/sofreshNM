<?php

namespace App\Services\Admin;

use App\Models\Category;
use App\Models\Extra;
use App\Models\Product;
use App\Services\BaseService\BaseService;
use Illuminate\Http\Request;

class ExtraService extends BaseService
{
    protected $categories;

    protected $extra;

    protected $product;

    protected $request;

    protected $storeService;

    protected $productService;

    public function __construct() {
        $this->categories = new Category;
        $this->extra = new Extra;
        $this->product = new Product;
        $this->request = new Request;
        $this->storeService = new StoreService;
        $this->productService = new ProductService;
    }

    public function getExtraByProduct($extra, $status = null) {
        try {
            $extras = $extra->products()->get();

            return collect($extras)->where('pivot.is_active', (bool) $status)->all();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateExtraProductToStore($extra, $data) {
        try {
            $store = $extra->stores()->where('store_id', $data['store_id'])->first();
            if (empty($store)) {
                $extra->stores()->attach($data['store_id'],
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );
                $store = $this->storeService->getStoreById($data['store_id']);

                return $store->extras;
            }
            $extra->stores()->updateExistingPivot($data['store_id'],
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );

            $extra->products()->updateExistingPivot($data['product_id'],
                [
                    'is_active' => $data['is_active'],
                    'price' => $data['price'],
                    'discount' => $data['discount'],
                    'quantity' => $data['quantity'],
                    'image' => isset($data['image']) ?? $data['image'],
                    'assigned_by' => auth()->user()->id,
                ]
            );

            return $store->extras;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getExtraById($id) {
        try {
            return $this->extra->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function reformCartExtraData(array $extras){
        $newExtras = collect($extras)->map(function($extra){
            $new_extra = $this->getExtraById($extra['extra_id']);
            return [
                "id" => $new_extra->id,
                "name" => $new_extra->name,
                "price" => $new_extra->price,
                "quantity" => $extra['quantity'],
                "total_amount" => $extra['total_amount']
            ];
        });
        return $newExtras->all();
    }
}
