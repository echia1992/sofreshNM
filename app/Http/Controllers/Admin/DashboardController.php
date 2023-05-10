<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\BaseService\DashboardService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;

class DashboardController extends Controller
{
    private $dashboardService;
    public function __construct(DashboardService $dashboardService) {
        $this->dashboardService = $dashboardService;
    }

    public function storeCount(Request $request) {
        return $this->dashboardService->getStoreCount($request);
    }

    public function orderCount(Request $request) {
        return $this->dashboardService->getOrderCount($request);
    }

    public function totalOrder(Request $request) {
        return $this->dashboardService->getTotalOrderAmount();
    }

    public function getTotalOrderByTime(Request $request){
        $total_order_amount = $this->dashboardService->getCompletedOrderByTime($request);
        return response()->json([
            'total' => $total_order_amount
        ]);
    }

    public function getStoreCompletedOrderByTime(Request $request){
        $total_order_amount = $this->dashboardService->getStoreCompletedOrderByTime($request);
        return response()->json([
            'total' => $total_order_amount
        ]);
    }
}
