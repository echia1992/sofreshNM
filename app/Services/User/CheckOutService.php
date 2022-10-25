<?php


namespace App\Services\User;

use App\Models\Cart;
use App\Models\CheckOut;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CheckOutService {

    function __construct(
        CheckOut $checkOut,
        CourierService $courierService,
        CartService $cartService,
    )
    {
        $this->checkOut = $checkOut;
        $this->courierService = $courierService;
        $this->cartService = $cartService;
    }

    function createCheckOut($data){
        try {
            $check_out_data = $data['checkout'];
            $courier_data = $data['courier'] ?? '';
            $user = auth()->user();

            $cart = $this->cartService->getCartById($data['checkout']['carts_id']);
            $total_cart_amount = $cart->sum('total_amount');

            DB::transaction(function () use($data, $user, $check_out_data, $total_cart_amount, $courier_data) {
                // create checkout
                $check_out = $user->checkOuts()->create(
                    array_merge($check_out_data, ['total_amount' => $total_cart_amount])
                );
        
                // create courier
                if($data['checkout']['delivery_type'] == 'order') {
                    $check_out->courier()->create(
                        array_merge($courier_data, [
                            "user_id" => $user->id
                        ])
                    );
                }
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }
    
    
}