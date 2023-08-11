<?php

namespace App\Services\BaseService;

use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    private $store;

    private $order;

    public function __construct(
        Store $store,
        Order $order
    ) {
        $this->store = $store;
        $this->order = $order;
    }

    public function authStore() {
        return auth()->user()?->store;
    }

    public function getStoreCount(Request $data): int {
        try {
            return $this->store->where('is_active', true)->count();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getOrderCount(Request $data) {
        try {
            if (is_null($this->authStore())) {
                return $this->order->whereNotNull('reference')
                    ->orWhereMonth('')->count();
            }

            return $this->authStore()->orders->count();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getTotalOrderAmount() {
        try {
            if (is_null($this->authStore())) {
                return $this->order->where('order_status', Order::COMPLETED)->sum('total_amount');
            }

            return $this->authStore()->orders->where('order_status', Order::COMPLETED)->sum('total_amount');
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCompletedOrderByTime(Request $request){
        try {
            $orders = $this->order->where('order_status', Order::COMPLETED);
            $total_order_amount = $this->getOrderByTime($request, $orders);   

           return $total_order_amount;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getStoreCompletedOrderByTime(Request $request){
        try {
            $orders = $this->authStore()->orders()->where('order_status', Order::COMPLETED);
          
            $total_order_amount = $this->getOrderByTime($request, $orders);   

           return $total_order_amount;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getOrderByTime(Request $request, $order){
        $start_of_week = now()->startOfWeek();
        $end_of_week = now()->endOfWeek();
        $order = match($request->query('time')) {
            "today" => $order->whereDay('created_at', now())->sum('total_amount'),
            "month" => $order->whereMonth('created_at', now())->sum('total_amount'),
            "year" => $order->whereYear('created_at', now())->sum('total_amount'),
            "week" => $order->whereBetween('created_at', [$start_of_week, $end_of_week])->sum('total_amount'),
            default => $order->sum('total_amount')
        };
        return $order;
    }

}
