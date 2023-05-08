<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(DashboardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function storeCount(Request $request)
    {
        return $this->dashboardService->getStoreCount($request);
    }

    public function orderCount(Request $request)
    {
        return $this->dashboardService->getOrderCount($request);
    }

    public function totalOrder(Request $request)
    {
        return $this->dashboardService->getTotalOrderAmount();
    }
}
