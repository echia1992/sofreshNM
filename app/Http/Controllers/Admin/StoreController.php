<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Store\StoreRequest;
use App\Http\Requests\Admin\Store\UpdateStoreRequest;
use App\Http\Resources\Admin\GenericPivotResource;
use App\Http\Resources\Admin\MealPlanResource;
use App\Http\Resources\Admin\ProductResource;
use App\Http\Resources\Admin\StoreResource;
use App\Models\Store;
use App\Services\Admin\StoreService;
use Illuminate\Support\Facades\Response;

class StoreController extends Controller
{
    public function __construct(StoreService $storeService){
        $this->storeService = $storeService;
    }

    function createStore(StoreRequest $request, Store $store){
      $new_store = $this->storeService->createStore(
        array_merge($request->validated(), ['name' => $request->store_name]), 
        $store
    );
      return Response::createdResponse("New Store Created", new StoreResource($new_store));
    }

    function getAllStores(){
        $all_stores = $this->storeService->getAllStores();
        return Response::successResponse("Stores Fetched", StoreResource::collection($all_stores));
    }

    function getSingleStore(Store $store){
        return Response::successResponse("Store Found", new StoreResource($store->loadMissing('user')));
    }

    function updateStore(UpdateStoreRequest $request, Store $store){
        $updated_store = $this->storeService->updateStore($store, $request->validated());
        return Response::successResponse("Store Updated", new StoreResource($updated_store));
    }

    function getStoreProduct(Store $store){
        return GenericPivotResource::collection($store->getActiveProducts);
    }
    
    function getStoreMealPlan(Store $store){
        return GenericPivotResource::collection($store->getActiveMealPlans);
    }

    function getStoreExtras(Store $store){
        return GenericPivotResource::collection($store->getActiveExtras);
    }

}
