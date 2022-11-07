<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\AddCheckOutRequest;
use App\Services\Integration\ShiipService;
use App\Services\User\CheckOutService;
use Illuminate\Http\Request;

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
        return $request->validated();    
        return $this->checkOutService->createCheckOut($request->validated());
    }
}
