<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AddOrderRequest;
use App\Http\Requests\User\CartFormRequest;
use App\Http\Resources\Admin\OrderResource;
use App\Models\Order;
use App\Models\Store;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Integration\PaystackService;
use App\Services\Integration\ShiipService;
use App\Services\User\CartService;
use App\Services\User\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    private $orderService;
    private $cartService;
    function __construct()
    {
        $this->orderService = new OrderService;
        $this->cartService = new CartService;
    }

    function addOrder(AddOrderRequest $orderRequest, CartFormRequest $cartFormRequest){  
        $cart = $this->cartService->addToCart($cartFormRequest->validated());
        $cart_ids = $cart->pluck('id');
        return $this->orderService->createOrder($orderRequest->validated(), $cart_ids);
    }

    function userOrders(Request $request){
        $user_orders = $this->orderService->getUserOrders($request);
        return $user_orders;
    }

    function singleOrder(Order $order){
        return OrderResource::make($order);
    }


}
