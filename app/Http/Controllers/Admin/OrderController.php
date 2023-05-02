<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStatusRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Models\Order;
use App\Services\BaseService\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    private $orderService;
    function __construct()
    {
        $this->orderService = new OrderService;
    }
   
    function getAllOrders(Request $request){
        $orders = Order::with(['users', 'store'])->paginateData($request);
        return OrderResource::collection($orders);
    }

    function getSingleorder(Order $order){
        return OrderResource::make($order);
    }

    function changeOrderStatus(Order $order, UpdateOrderStatusRequest $request){
        $order = $this->orderService->updateOrderOrderStatus($order, $request->validated());
        return OrderResource::make($order);
    }
}
