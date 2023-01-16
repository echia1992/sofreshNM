<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubAdmin\CheckOutResource;
use App\Models\CheckOut;
use App\Services\SubAdmin\StoreService;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    function __construct(StoreService $storeService)
    {
        $this->storeService = $storeService;
    }


    function viewOrders(){
        $orders = $this->storeService->viewOrders();
        return CheckOutResource::collection($orders);
    }

    function singleOrder(CheckOut $order){
        return CheckOutResource::make($order);
    }

}
