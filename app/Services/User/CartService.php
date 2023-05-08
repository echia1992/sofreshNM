<?php

namespace App\Services\User;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Services\Admin\ExtraService;
use App\Services\Admin\ProductService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class CartService
{
    private $product;

    private $user;

    private $cart;

    private $productService;

    private $extraService;

    public function __construct()
    {
        $this->product = new Product();
        $this->user = new User();
        $this->cart = new Cart();
        $this->productService = new ProductService();
        $this->extraService = new ExtraService();
    }

    public function getExtraProductData($extras)
    {
        $extra_data = collect($extras)->map(function ($data) {
            $extra = $this->extraService->getExtraById($data['extra_id']);
            $extra_amount = (int) $extra->price * $data['quantity'];

            return [
                'extra_id' => $data['extra_id'],
                'total_amount' => $extra_amount,
                'quantity' => $data['quantity'],
            ];
        });

        return $extra_data->all();
    }

    public function reformCartData($data)
    {
        $cart_data = collect($data)->map(function ($data) {
            $product = $this->productService->getProductById($data['product_id']);
            $product_total_amount = (int) $product->price * $data['quantity'];
            if (Arr::exists($data, 'extras')) {
                $extras = $this->getExtraProductData(($data['extras']));
            }

            return [
                'product_id' => $data['product_id'],
                'total_amount' => $product_total_amount,
                'quantity' => $data['quantity'],
                'extras' => $extras ?? '',
                'cart_id' => $data['cart_id'] ?? '',
            ];
        });

        return $cart_data->all();
    }

    public function addToCart($data)
    {
        try {
            $user = Auth::user();

            $data = $data['cart'];

            $carts = $this->reformCartData($data);

            $carts = $user->carts()->createMany($carts);

            return $carts;

            // foreach($carts as $cart){
            //     $user->carts()->updateOrCreate(
            //         [
            //             "id" => $cart['cart_id'] ?? ''
            //         ],
            //         Arr::except($cart, $cart['cart_id'] ?? '')
            //     );
            // }
            // return $user->activeCarts;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCartById($ids)
    {
        try {
            return $this->cart->whereIn('id', $ids)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function viewCarts()
    {
        try {
            $user = Auth::user();

            return $user->carts->where('active', true)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function decreaseQuantity($data, $cart)
    {
        try {
            $user = Auth::user();
            $cart_data = $user->carts()->where('id', $cart->id)->first();
            if ($cart_data->quantity == 0) {
                $cart_data->delete();
            }

            return $cart_data->decrement('quantity', $data['quantity'] ?? 1);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function increaseQuantity($data, $cart)
    {
        try {
            $user = Auth::user();

            return $user->carts()->where('id', $cart->id)
                                ->increment('quantity',
                                    $data['quantity'] ?? 1);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function checkProductQuantityInStore($cart)
    {
        try {
            $product = $cart->store->products->where('pivot.product_id', $cart->product_id)->first();
            if ($product->pivot->quantity == $cart->quantity || $product->pivot->quantity < $cart->quantity) {
                return [
                    'quantity' => 0,
                ];
            }

            return [
                'quantity' => $product?->pivot?->quantity,
            ];
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function checkPlanQuantityInStore($cart)
    {
        try {
            $plan_type = $cart->store->planTypes->where('pivot.meal_plan_id', $cart->plan_type_id)->first();
            if ($plan_type->pivot->quantity == $cart->quantity || $plan_type->pivot->quantity < $cart->quantity) {
                return [
                    'quantity' => 0,
                ];
            }

            return [
                'quantity' => $plan_type?->pivot?->quantity,
            ];
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
