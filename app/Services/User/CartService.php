<?php 

namespace App\Services\User;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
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
            $cart_data = collect($data);
            $user = Auth::user();
            $cart_data->each(function($cart, $key) use($user){
                $user->carts()->createMany($cart);
            });
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function viewCarts(){
        try {
            $user = Auth::user();
            return $user->carts;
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
            return $user->carts()->where('id', $cart->id)->increment('quantity', $data['quantity'] ?? 1);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}