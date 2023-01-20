<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AddOrderRequest;
use App\Models\Store;
use App\Models\Transaction;
use App\Services\Integration\PaystackService;
use App\Services\Integration\ShiipService;
use App\Services\User\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    function __construct(
        OrderService $OrderService,
        ShiipService $shiipService
    )
    {
        $this->OrderService = $OrderService;
        $this->shiipService = $shiipService;
    }

    function addOrder(AddOrderRequest $request){  
        return $this->OrderService->createOrder($request->validated());
    }


}
