<?php 

namespace App\Services\User;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartService {
    
    function __construct(
        Product $product,
        User $user,
        Cart $cart
    )
    {
        $this->product = $product;
        $this->user = $user;
        $this->cart = $cart;
    }

    function addToCart($data){
        try {

            $user = Auth::user();
            
            $data = $data['cart'];

            foreach($data as $cart){
                $user->carts()->updateOrCreate(
                    [
                        "id" => $cart['cart_id']  ?? ''
                    ],
                    Arr::except($cart, $cart['cart_id'] ?? '')
                );
            }
            return $user->activeCarts;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getCartById($ids){
        try {
            return $this->cart->whereIn('id', $ids)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function viewCarts(){
        try {
            $user = Auth::user();
            return $user->carts->where('active', true)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function decreaseQuantity($data, $cart){
        try {
            $user = Auth::user();
            $cart_data = $user->carts()->where('id', $cart->id)->first();
            if($cart_data->quantity == 0){
                $cart_data->delete();
            }
            return $cart_data->decrement('quantity', $data['quantity'] ?? 1);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function increaseQuantity($data, $cart){
        try {
            $user = Auth::user();
            return $user->carts()->where('id', $cart->id)
                                ->increment('quantity', 
                                    $data['quantity'] ?? 1);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function checkProductQuantityInStore($cart){
        try {
            $product = $cart->store->products->where('pivot.product_id', $cart->product_id)->first();
            if($product->pivot->quantity == $cart->quantity || $product->pivot->quantity < $cart->quantity){
                return [
                    "quantity" => 0
                ];
            }
            return [
                "quantity" => $product?->pivot?->quantity
            ];
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function checkMealPlanQuantityInStore($cart){
        try {
            $meal_plan = $cart->store->mealPlans->where('pivot.meal_plan_id', $cart->meal_plan_id)->first();
            if($meal_plan->pivot->quantity == $cart->quantity || $meal_plan->pivot->quantity < $cart->quantity ){
                return [
                    "quantity" => 0
                ];
            }
            return [
                "quantity" => $meal_plan?->pivot?->quantity
            ];
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}