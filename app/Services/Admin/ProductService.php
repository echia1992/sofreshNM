<?php

namespace App\Services\Admin;

use App\Services\BaseService\BaseService;

class ProductService extends BaseService
{
    private $storeService;

    public function __construct()
    {
        $this->storeService = new StoreService();
        parent::__construct();
    }

    public function updateProductToStore($product, $data)
    {
        try {
            $store = $product->stores()->where('store_id', $data['store_id'])->first();
            if (empty($store)) {
                $product->stores()->attach($data['store_id'],
                    array_merge($data, ['assigned_by' => auth()->user()->id])
                );
                $store = $this->storeService->getStoreById($data['store_id']);

                return $store->products;
            }
            $product->stores()->updateExistingPivot($data['store_id'],
                array_merge($data, ['assigned_by' => auth()->user()->id])
            );

            return $store->products;
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
