<?php

namespace App\Services\Admin;

use App\Models\Order;
use App\Models\Store;
use Illuminate\Http\Request;

class DashboardService
{
    private $store;

    private $order;

    public function __construct()
    {
        $this->store = new Store();
        $this->order = new Order();
    }

    public function authStore()
    {
        return auth()->user()?->store;
    }

    public function getStoreCount(Request $data): int
    {
        try {
            return $this->store->where('is_active', true)->count();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getOrderCount(Request $data)
    {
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

    public function getTotalOrderAmount()
    {
        try {
            if (is_null($this->authStore())) {
                return $this->order->where('payment_status', Order::PAID)->sum('total_amount');
            }

            return $this->authStore()->orders->where('payment_status', Order::PAID)->sum('total_amount');
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
