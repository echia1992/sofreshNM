<?php

namespace App\Http\Controllers\Admin\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRequest;
use App\Http\Requests\UpdateStoreRequest;
use App\Http\Resources\StoreResource;
use App\Models\Store;
use App\Services\Stores\StoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Response;

class StoreController extends Controller
{
    public function __construct(StoreService $storeService)
    {
        $this->storeService = $storeService;
    }

    function createStore(StoreRequest $request){
      $new_store = $this->storeService->createStore($request->validated());
      return Response::createdResponse("New Store Created", new StoreResource($new_store));
    }

    function getAllStores(){
        $all_stores = $this->storeService->getAllStores();
        if($all_stores->isEmpty()){
            return Response::notFoundResponse("No Stores");
        }
        return Response::successResponse("Stores Fetched", StoreResource::collection($all_stores));
    }

    function getSingleStore($slug){
        $store = $this->storeService->getSingleStore($slug);
        if(is_null($store)) {
            return Response::notFoundResponse("No Store With this Info");
        }
        return Response::successResponse("Store Found", new StoreResource($store));
    }

    function updateStore($slug, UpdateStoreRequest $request){
        $updated_store = $this->storeService->updateStore($slug, $request->validated());
        return Response::successResponse("Store Updated", new StoreResource($updated_store));
    }
}
