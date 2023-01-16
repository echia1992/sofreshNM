<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Models\CheckOut;
use App\Services\BaseService\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }
   
    function getAllOrders(Request $request){
        $orders = CheckOut::paginateData($request);
        return OrderResource::collection($orders);
    }

    function getSingleorder(CheckOut $order){
        return OrderResource::make($order);
    }

    function changeOrderStatus(Checkout $check_out, UpdateOrderStatusRequest $request){
        $order = $this->orderService->updateCheckOutOrderStatus($check_out, $request->validated());
        return OrderResource::make($order);
    }
}
