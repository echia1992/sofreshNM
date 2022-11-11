<?php


namespace App\Services\User;

use App\Models\Cart;
use App\Models\CheckOut;
use App\Models\Product;
use App\Models\ProductStore;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;



class CheckOutService {

    function __construct(
        CheckOut $checkOut,
        CourierService $courierService,
        CartService $cartService,
        ProductStore $productStore,
        Product $product
    )
    {
        $this->checkOut = $checkOut;
        $this->courierService = $courierService;
        $this->cartService = $cartService;
        $this->productStore = $productStore;
        $this->product = $product;
    }

    function generateReference($length)
    {
        try {
            $reference = Str::random($length);
            $check_referenece = $this->getCheckoutByReference($reference);
            if($check_referenece){
                return $this->generateReference($length);
            }
            return Str::upper($reference);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function createCheckOut($data){
        try {
            $check_out_data = $data['checkout'];
            $courier_data = $data['courier'] ?? '';
            $transaction = $data['transaction'];
            $user = auth()->user();

            // get all cart by there ids and sum the total amount
            $cart = $this->cartService->getCartById($data['checkout']['carts_id']);
            $total_cart_amount = $cart->sum('total_amount');

            DB::transaction(function () use($data, $user, $check_out_data, $total_cart_amount, $courier_data, $cart, $transaction) {
                
                // create checkout
                $check_out = $user->checkOuts()->create(
                    array_merge($check_out_data, 
                        [
                            "total_amount" => $total_cart_amount,
                            "reference" => $this->generateReference(12),
                            "delivery_fee" => $courier_data['delivery_fee'] ?? NULL
                        ]
                    )
                );

                //update cart to inactive
                $cart->each(fn($item) => $item->update(["is_active" => false]));

                $delivery_fee = $courier_data['delivery_fee'] ?? 0;
                //create transaction
                $user->transactions()->create([
                    "check_out_id" => $check_out->id,
                    "reference" => $transaction['reference'],
                    "transaction_id" => $transaction['transaction_id'],
                    "amount" => $total_cart_amount + $delivery_fee,
                    "status" => "pending"
                ]);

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


    function checkIfStoreHasProduct($cart_ids, $store){
        try {
            
            $carts = $this->cartService->getCartById($cart_ids);
            foreach($carts as $cart){
                $check_product = $this->productStore->where('store_id', $store)
                                    ->where('product_id', $cart['product_id'])
                                    ->first();

                $product = $this->product->where('id', $cart['product_id'])->first();
                $message = "This store does not have $product->name in stock";

                if(is_null($check_product)){
                    return [
                        "message" => $message
                    ];
                }
    
                if($cart['quantity'] > $check_product->quantity){
                    $message = "This store does not have $product->name of this quantity in stock";
                    return [
                        "message" => $message
                    ];
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getCheckoutById($id){
        try {
            return $this->checkOut->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function getCheckoutByReference($reference){
        try {
            return $this->checkOut->where('reference', $reference)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function updateCheckout(){

    }
    
    
}