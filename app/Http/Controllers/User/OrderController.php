<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AddOrderRequest;
use App\Http\Requests\User\CartFormRequest;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use App\Services\User\CartService;
use App\Services\User\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class OrderController extends Controller
{
    private $orderService;

    private $cartService;

    private $relationalModel;

    public function __construct(
        OrderService $orderService,
        CartService $cartService
    ) {
        $this->orderService = $orderService;
        $this->cartService = $cartService;
        $this->relationalModel = [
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

    public function addOrder(AddOrderRequest $orderRequest, CartFormRequest $cartFormRequest) {
        $cart = $this->cartService->addToCart($cartFormRequest->validated());
        $cart_ids = $cart->pluck('id');
        return $this->orderService->createOrder($orderRequest->validated(), $cart_ids);
    }

    public function userOrders(Request $request) {
        $user_orders = $this->orderService->getUserOrders($request);
        return $user_orders;
    }

    public function singleOrder(Order $order) {
        return OrderResource::make($order->load($this->relationalModel));
    }
}
