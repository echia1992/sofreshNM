<?php

namespace App\Services\User;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Services\Admin\ExtraService;
use App\Services\Admin\PlanService;
use App\Services\Admin\ProductService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartService
{
    private $product;

    private $user;

    private $cart;

    private $productService;

    private $extraService;

    private $planService;

    public function __construct() {
        $this->product = new Product;
        $this->user = new User;
        $this->cart = new Cart;
        $this->productService = new ProductService;
        $this->extraService = new ExtraService;
        $this->planService = new PlanService;
    }

    public function getExtraProductData($extras) {
        $extra_data = collect($extras)->map(function ($data) {
            $extra = $this->extraService->getExtraById($data['extra_id']);
            $extra_amount = (int) $extra->price * $data['quantity'];

            return [
                'extra_id' => $data['extra_id'],
                'quantity' => $data['quantity'],
                'extra_cost' => $extra->price,
                'total_amount' => $extra_amount,
            ];
        });

        return $extra_data->all();
    }

    private function getProductPriceOrDiscountPrice($product_id, $quantity){
        $product = $this->productService->getProductById($product_id);
        $product_cost = is_null($product->discount) 
        ? (int) $product->price
        : (int) $product->discount;

        $product_total_amount = $product_cost * $quantity;
        return [
            "product_cost" => $product_cost,
            "product_total_amount" => $product_total_amount
        ];
    }

    private function getPlanPriceOrDiscountPrice(int $plan_type_id, int $quantity, int $duration){
        $plan_type = $this->planService->getPlanTypeById($plan_type_id);
        $cost = collect($plan_type->duration)->map(function($plan_type) use($duration, $quantity){
            if($plan_type['days'] === $duration){
                // $product_cost = $plan_type['price'] == 0 
                // ? (int) $plan_type['price']
                // : (int) $plan_type['price'];

                $product_cost = $plan_type['price'];

                $product_total_amount = $product_cost * $quantity;
                return [
                    "product_cost" => $product_cost,
                    "product_total_amount" => $product_total_amount
                ];
            }
        });
        return $cost->all();
    }
    
    private function recalculatePlansCartInfo($plans){
        $plans = collect($plans)->map(function($plan){
            [
                'product_cost' => $product_cost, 
                'product_total_amount' => $product_total_amount
            ] = $this->getPlanPriceOrDiscountPrice(
                $plan['plan_type_id'], $plan['quantity'], $plan['plan_duration']
            )[0];
    
            return [
                'plan_type_id' => $plan['plan_type_id'],
                'product_cost' => $product_cost,
                'quantity' => $plan['quantity'],
                'total_amount' => $product_total_amount,
                'meta' => ["adjustment" => $plan['plan_preference'] ?? '']
            ];
        }); 
        return $plans->all();
    }

    private function recalculateProductsCartInfo($products){
        $products = collect($products)->map(function($product){
            [
                'product_cost' => $product_cost, 
                'product_total_amount' => $product_total_amount
            ] = $this->getProductPriceOrDiscountPrice($product['product_id'], $product['quantity']);
            if (Arr::exists($product, 'extras')) {
                $extras = $this->getExtraProductData(($product['extras']));
            }

            return [
                'product_id' => $product['product_id'],
                'product_cost' => $product_cost,
                'quantity' => $product['quantity'],
                'total_amount' => $product_total_amount,
                'extras' => $extras ?? NULL,
            ];
        }); 

        return $products->all();
    }

    private function reformCartData($data) {
        $plans = [];
        $products = [];
        if(Arr::exists($data, 'products')){
            $products = $this->recalculateProductsCartInfo($data['products']);
        }

        if(Arr::exists($data, 'plans')){
            $plans = $this->recalculatePlansCartInfo($data['plans']);
        }

        return array_merge($products, $plans);
    }

    public function addToCart($data) {
        try {
            $user = Auth::user();

            $cart_data = $data['cart'];

            $carts = $this->reformCartData($cart_data);

            return $user->carts()->createMany($carts);

        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCartById($ids) {
        try {
            return $this->cart->whereIn('id', $ids)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function viewCarts() {
        try {
            $user = Auth::user();

            return $user->carts->where('active', true)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function decreaseQuantity($data, $cart) {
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

    public function increaseQuantity($data, $cart) {
        try {
            $user = Auth::user();

            return $user->carts()->where('id', $cart->id)
                                ->increment('quantity',
                                    $data['quantity'] ?? 1);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function checkProductQuantityInStore($cart) {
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

    public function checkPlanQuantityInStore($cart) {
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
