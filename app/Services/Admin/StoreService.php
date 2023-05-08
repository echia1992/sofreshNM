<?php

namespace App\Services\Admin;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;

class StoreService {

    private $store;
    private $request;
    public function __construct()
    {
        $this->store = new Store();
        $this->request = new Request();
    }

    public function createStore(array $data, $store): Store{
        try {
            $store  = $this->store->updateOrCreate(
                [
                    'id' => $store?->id
                ],
                $data
            );
            return $store;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getAllStores(){
        try {
            return $this->store->with('user')->paginateData($this->request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function updateStore($store, $data): Store {
        try {
            $store->update($data);
            return $store;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getStoreById($id){
        try {
          return $this->store->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

}