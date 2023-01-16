<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    function storeCount(Request $request){
        return $this->dashboardService->getStoreCount($request);
    }

    function orderCount(Request $request){
        return $this->dashboardService->getOrderCount($request);
    }

    function totalOrder(Request  $request){
        return $this->dashboardService->getTotalOrderAmount();
    }
}
