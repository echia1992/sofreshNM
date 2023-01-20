<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\SubAdmin\OrderResource;
use App\Models\Order;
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
        return OrderResource::collection($orders);
    }

    function singleOrder(Order $order){
        return OrderResource::make($order);
    }

}
