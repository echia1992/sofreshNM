<?php

namespace App\Services\SubAdmin;

use App\Models\Category;
use App\Models\Product;
use App\Services\BaseService\BaseService;
use Illuminate\Http\Request;

class ExtraService extends BaseService
{
    private $product;

    private $category;

    private $request;

    public function __construct(
        Product $product,
        Category $category,
    ) {
        $this->product = $product;
        $this->category = $category;
        $this->request = new Request;
    }

    public function authStore() {
        return auth()->user()->store;
    }

    public function updateExtraToStoreProduct($data, $extra) {
        try {
            $store = $this->authStore();

            $extra_store_product = $extra->stores()->where('store_id', $data['store_id'])->first();

            if (empty($extra_store_product)) {
                $extra->stores()->attach($store->id,
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );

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

    public function getStoreProductExtras($status = null) {
        try {
            $extras = $this->authStore()->extras;
            if (! is_null($status)) {
                return collect($extras)->where('pivot.is_active', (bool) $status)->all();
            }

            return $extras;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
