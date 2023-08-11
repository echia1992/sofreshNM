<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateOrderStoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use App\Services\BaseService\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    private $orderService;
    private $relationalModel;
    public function __construct(
        OrderService $orderService
    ) {
        $this->orderService = $orderService;
        $this->relationalModel = [
            'user',
            'store',
            'transaction',
            'orderDetails' => [
                'product',
                'planType' =>[
                    'plan:id,name'
                ],
                'extraOrders' => [
                    'extra'
                ]
            ]
        ];
    }


    public function getAllOrders(Request $request) {
        $orders = Order::with(
            $this->relationalModel
        )->paginateData($request);

        return OrderResource::collection($orders);
    }

    public function getSingleorder(Order $order) {
        return OrderResource::make($order->load($this->relationalModel));
    }

    public function changeOrderStore(Order $order, UpdateOrderStoreRequest $request) {
        $order = $this->orderService->updateOrderOrderStatus($order, $request->validated());
    }
}
