<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\CartFormRequest;
use App\Http\Resources\User\CartResource;
use App\Models\Cart;
use App\Services\User\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    function getAllCarts(){
        try {
            $carts = auth()->user()->carts;
            return CartResource::collection($carts);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getACart(Cart $cart){
        try {
            return new CartResource($cart);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function addToCart(CartFormRequest $request){
        return $this->cartService->addToCart($request);
    }

    function removeCart(Cart $cart){
        try {
            return $cart->delete();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function decreaseQuantity(Request $request, Cart $cart){
        $data = $request->validate([
            'quantity' => ['bail', 'nullable', 'numeric']
        ]);
        return $this->cartService->decreaseQuantity($data, $cart);
    }

    function increaseQuantity(Request $request, Cart $cart){
        $data = $request->validate([
            'quantity' => ['bail', 'nullable', 'numeric']
        ]);
        return $this->cartService->increaseQuantity($data, $cart);
    }
}
