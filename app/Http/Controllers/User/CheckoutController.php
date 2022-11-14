<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AddCheckOutRequest;
use App\Models\Store;
use App\Models\Transaction;
use App\Services\Integration\PaystackService;
use App\Services\Integration\ShiipService;
use App\Services\User\CheckOutService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    function __construct(
        CheckOutService $checkOutService,
        ShiipService $shiipService
    )
    {
        $this->checkOutService = $checkOutService;
        $this->shiipService = $shiipService;
    }

    function addCheckout(AddCheckOutRequest $request){  
        return $this->checkOutService->createCheckOut($request->validated());
    }

}
