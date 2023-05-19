<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStoreRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Models\Order;
use App\Services\BaseService\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private $orderService;

    public function __construct() {
        $this->orderService = new OrderService;
    }

    public function getAllOrders(Request $request) {
        $orders = Order::with(
            [
                'user', 
                'store', 
                'orderDetails' => [
                    'product',
                    'orderDetailExtras.extra'
                ]
            ]
        )->paginateData($request);

        return OrderResource::collection($orders);
    }

    public function getSingleorder(Order $order) {
        return OrderResource::make($order->load(['user', 'store']));
    }

    public function changeOrderStore(Order $order, UpdateOrderStoreRequest $request) {
        $order = $this->orderService->updateOrderOrderStatus($order, $request->validated());
    }
}
