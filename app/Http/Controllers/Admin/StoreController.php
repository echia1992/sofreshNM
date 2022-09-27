<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddProductToStoreRequest;
use App\Http\Requests\Store\StoreRequest;
use App\Http\Requests\Store\UpdateStoreRequest;
use App\Http\Resources\Admin\StoreResource;
use App\Models\MealPlan;
use App\Models\Product;
use App\Models\Store;
use App\Services\Admin\StoreService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;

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
        return Response::successResponse("Stores Fetched", StoreResource::collection($all_stores));
    }

    function getSingleStore(Store $store){
        return Response::successResponse("Store Found", new StoreResource($store));
    }

    function updateStore(UpdateStoreRequest $request, Store $store){
        $updated_store = $this->storeService->updateStore($store, $request->validated());
        return Response::successResponse("Store Updated", new StoreResource($updated_store));
    }

    function getProductStore(Store $store){
        return $store->getActiveProducts;
    }
    
    function getMealPlanStore(Store $store){
        return $store->getActiveMealPlans;
    }

}
