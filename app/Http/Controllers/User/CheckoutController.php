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
        $check_out_data = $request->validated()['checkout'];
        $courier_data = $request->validated()['courier'];
        
        return $check_out_data;
       
        return $this->checkOutService->createCheckOut($request->validated());
    }
}
