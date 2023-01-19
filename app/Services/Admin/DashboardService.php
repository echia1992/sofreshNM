<?php

namespace App\Services\Admin;

use App\Models\CheckOut;
use App\Models\Store;
use Illuminate\Http\Request;

class DashboardService {    

    function __construct(
        Store $store,
        CheckOut $checkout
    )
    {
        $this->store = $store;
        $this->checkout = $checkout;
    }

    function authStore(){
        return auth()->user()?->store;
    }

    function getStoreCount(Request $data): int{
        try {
            return $this->store->where('is_active', true)->count();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getOrderCount(Request $data){
        try {
            
            if(is_null($this->authStore())){
                return $this->checkout->whereNotNull('reference')
                    ->orWhereMonth('')->count();
            }
            return $this->authStore()->checkOuts->count();

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getTotalOrderAmount(){
        try {
            
            if(is_null($this->authStore())){
                return $this->checkout->where('payment_status', CheckOut::PAID)->sum('total_amount');
            }
            return $this->authStore()->checkOuts->where('payment_status', CheckOut::PAID)->sum('total_amount');

        } catch (\Throwable $th) {
            throw $th;
        }
    }
}