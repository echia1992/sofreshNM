<?php


namespace App\Services\User;

use App\Jobs\AdminEmailForNewOrder;
use App\Jobs\SubAdminEmailForNewOrder;
use App\Jobs\UserEmailForNewOrder;
use App\Mail\EmailAdminNewOrder;
use App\Mail\EmailCustomerNewOrder;
use App\Mail\EmailSubAdminNewOrder;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductStore;
use App\Models\Transaction;
use App\Services\Integration\PaystackService;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class OrderService {
    public $response;

    function __construct(
        Order $order,
        CourierService $courierService,
        CartService $cartService,
        ProductStore $productStore,
        Product $product
    )
    {
        $this->order = $order;
        $this->courierService = $courierService;
        $this->cartService = $cartService;
        $this->productStore = $productStore;
        $this->product = $product;
    }

    function generateReference($length)
    {
        try {
            $reference = Str::random($length);
            $check_referenece = $this->getOrderByReference($reference);
            if($check_referenece){
                return $this->generateReference($length);
            }
            return Str::upper($reference);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function createOrder($data){
        try {
            $order_data = $data['order'];
            // $courier_data = $data['courier'] ?? '';
            $customer_data = $data['customer_data'] ?? '';
            $user = auth()->user();

            // get all cart by there ids and sum the total amount
            $cart = $this->cartService->getCartById($data['order']['carts_id']);

            $extras = $cart->pluck('extras')->flatten(1);

            $extras_amount = $extras->sum('total_amount');

            $cart_amount = $cart->sum('total_amount');

            $total_cart_amount = $cart_amount + $extras_amount;

            $transaction = DB::transaction(function () use($data, $user, $order_data, $total_cart_amount, $cart, $customer_data) {

                // create Order
                $order = $user->orders()->create(
                    array_merge($order_data,
                        [
                            "total_amount" => $total_cart_amount,
                            "reference" => $this->generateReference(12),
                            "delivery_fee" => $order_data['delivery_fee'] ?? NULL,
                            "delivery_address" => $order_data['delivery_address'] ?? NULL
                        ]
                    )
                );

                //update customer info
                if(! empty($customer_data)){
                    $user->update([
                        "meta" => $customer_data
                    ]);
                }

                //update cart to inactive
                $cart->each(fn($item) => $item->update(["is_active" => false]));

                $delivery_fee = $order_data['delivery_fee'] ?? 0;

                //initialize transaction
                $total_amount = ($total_cart_amount + $delivery_fee) * 100;

                $data = [
                    "email" => Auth::user()->email,
                    "amount" => $total_amount,
                    "callback_url" => config('services.paystack.callback_url')
                ];

                $this->response = $this->initializeTranaction($data);
                $response_data = json_decode($this->response, false);

                 //create transaction
                return $user->transactions()->create([
                    "order_id" => $order->id,
                    "reference" => $response_data->data->reference,
                    "access_code" => $response_data->data->access_code,
                    "amount" => $total_cart_amount + $delivery_fee,
                    "status" => Transaction::PENDING
                ]);

            });

            if($transaction){
                //send mail
                Bus::chain([
                    AdminEmailForNewOrder::dispatch( new EmailAdminNewOrder($user, $this->order)),
                    SubAdminEmailForNewOrder::dispatch( new EmailSubAdminNewOrder($user, $this->order)),
                    UserEmailForNewOrder::dispatch( new EmailCustomerNewOrder($user, $this->order)),
                ])->dispatch();

                return $this->response;
            }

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

    function getOrderById($id){
        try {
            return $this->order->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    function initializeTranaction($data){
        $paystack = App::make(PaystackService::class);
        return $paystack->initializeTransaction($data);
    }


    function getOrderByReference($reference){
        try {
            return $this->order->where('reference', $reference)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}
