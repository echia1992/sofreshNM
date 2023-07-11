<?php

namespace App\Http\Controllers\SubAdmin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use App\Services\SubAdmin\StoreService;

class StoreController extends Controller
{
    private $storeService;
    private $relationalModel;
    public function __construct(StoreService $storeService) {
        $this->storeService = $storeService;
        $this->relationalModel = $this->relationalModel = [
            'user',
            'store',
            'transaction',
            'orderDetails' => [
                'product',
                'planType',
                'extraOrders' => [
                    'extra'
                ]
            ]
        ];
    }

    public function viewOrders() {
        $orders = $this->storeService->viewOrders();
        return OrderResource::collection($orders);
    }

    public function singleOrder(Order $order) {
        return OrderResource::make($order->load($this->relationalModel));
    }
}
