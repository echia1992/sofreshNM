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
    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function getUserActiveCarts()
    {
        try {
            $carts = auth()->user()->carts->where('is_active', true);

            return CartResource::collection($carts);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getACart(Cart $cart)
    {
        try {
            return new CartResource($cart);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function addToCart(CartFormRequest $request)
    {
        $new_carts = $this->cartService->addToCart($request->validated());

        return CartResource::collection($new_carts);
    }

    public function removeCart(Cart $cart)
    {
        try {
            return $cart->delete();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function decreaseQuantity(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'quantity' => ['bail', 'nullable', 'numeric'],
        ]);

        return $this->cartService->decreaseQuantity($data, $cart);
    }

    public function increaseQuantity(Request $request, Cart $cart)
    {
        $data = $request->validate([
            'quantity' => ['bail', 'nullable', 'numeric'],
        ]);

        return $this->cartService->increaseQuantity($data, $cart);
    }

    public function checkProductQuantityInStore(Cart $cart)
    {
        return $this->cartService->checkProductQuantityInStore($cart);
    }

    public function checkMealPlanQuantityInStore(Cart $cart)
    {
        return $this->cartService->checkMealPlanQuantityInStores($cart);
    }
}
