<?php 

namespace App\Services\User;

use App\Models\Cart;
use App\Models\Product;
use App\Models\User;
use App\Services\Admin\ExtraService;
use App\Services\Admin\ProductService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CartService {
    
    function __construct(
        Product $product,
        User $user,
        Cart $cart,
        ProductService $productService,
        ExtraService $extraService
    )
    {
        $this->product = $product;
        $this->user = $user;
        $this->cart = $cart;
        $this->productService = $productService;
        $this->extraService = $extraService;
    }


    function getExtraProductData($extras){
        $extra_data = collect($extras)->map(function($data){
            $extra = $this->extraService->getExtraById($data['extra_id']);
            $extra_amount = (int)$extra->price * $data['quantity'];
            return [
                "extra_id" => $data['extra_id'],
                "total_amount" => $extra_amount,
                "quantity" => $data['quantity']
            ];

        });

        return $extra_data->all();
    }


    function reformCartData($data){
        $cart_data = collect($data)->map(function($data){
            $product = $this->productService->getProductById($data['product_id']);
            $product_total_amount = (int)$product->price * $data['quantity'];
            if(Arr::exists($data, 'extras')){
               $extras = $this->getExtraProductData(($data['extras']));
            }
            return [
                "product_id" => $data['product_id'],
                "total_amount" => $product_total_amount,
                "quantity" => $data['quantity'],
                "extras" => $extras ?? '' 
            ];
        });

        return $cart_data->all();

     }

    function addToCart($data){
        try {

            $user = Auth::user();
            
            $data = $data['cart'];

            $carts = $this->reformCartData($data);
            
            foreach($carts as $cart){
                $user->carts()->updateOrCreate(
                    [
                        "id" => $cart['cart_id'] ?? ''
                    ],
                    Arr::except($cart, $cart['cart_id'] ?? '')
                );
            }
            return $user->activeCarts;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getCartByIds($ids){
        try {
            return $this->cart->whereIn('id', $ids)->get();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function getCartById($id){
        try {
            return $this->cart->whereIn('id', $id)->first();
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

    function checkPlanQuantityInStore($cart){
        try {
            $plan_type = $cart->store->planTypes->where('pivot.meal_plan_id', $cart->plan_type_id)->first();
            if($plan_type->pivot->quantity == $cart->quantity || $plan_type->pivot->quantity < $cart->quantity ){
                return [
                    "quantity" => 0
                ];
            }
            return [
                "quantity" => $plan_type?->pivot?->quantity
            ];
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}