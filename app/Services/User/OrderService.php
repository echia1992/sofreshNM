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
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;


class OrderService {

    private $order;
    private $cartService;
    private $productStore;
    private $product;
    private $transactionService;

    function __construct()
    {
        $this->order = new Order;
        $this->cartService = new CartService;
        $this->productStore = new ProductStore;
        $this->product = new Product;
        $this->transactionService = new TransactionService;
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

    private function addOrder($user, $order_data){
        return $user->orders()->create($order_data);
    }


    function createOrder($data, $cart_ids){
        try {
            $order_data = $data['order'];

            $customer_data = $data['customer_data'] ?? '';
            $user = auth()->user();

            // get all cart by there ids and sum the total amount
            $cart = $this->cartService->getCartById($cart_ids);

            $extras = $cart->pluck('extras')->flatten(1);

            // sum the total amount of extra(s) in a product
            $extras_amount = $extras->sum('total_amount');

            // sum the actual amount of the product(s)
            $cart_amount = $cart->sum('total_amount');

            // sum the total product cost and the extras cost
            $total_cart_amount = $cart_amount + $extras_amount;

            $payment_url = DB::transaction(function () use($cart_ids, $data, $user, $order_data, $total_cart_amount, $cart, $customer_data) {

                // create Order
                $other_order_data = [
                    "carts_id" => $cart_ids,
                    "total_amount" => $total_cart_amount,
                    "reference" => $this->generateReference(12),
                    "delivery_fee" => $order_data['delivery_fee'] ?? NULL,
                    "delivery_address" => $order_data['delivery_address'] ?? NULL
                ];
                $order = $this->addOrder($user, array_merge($order_data, $other_order_data));

                //update customer info
                if(! empty($customer_data)){
                    $user->update([
                        "meta" => $customer_data
                    ]);
                }

                //update cart to inactive
                $cart->each(fn($item) => $item->update(["is_active" => false]));

                $delivery_fee = $order_data['delivery_fee'] ?? 0;

                //transaction
                $total_amount = ($total_cart_amount + $delivery_fee) * 100;
                $data = [
                    "email" => Auth::user()->email,
                    "amount" => $total_amount,
                    "callback_url" => config('services.paystack.callback_url')
                ];

                //initialize transaction
                $response = $this->initializeTranaction($data);
                $response_data = json_decode($response, false);

                //create transaction
                $transaction_data = [
                    "order_id" => $order->id,
                    "reference" => $response_data->data->reference,
                    "access_code" => $response_data->data->access_code,
                    "amount" => $total_cart_amount + $delivery_fee,
                    "status" => Transaction::PENDING
                ];
                $this->transactionService->addTransaction($user, $transaction_data);

                // chain jobs to send after order is placed 
                Bus::chain([
                    new UserEmailForNewOrder($user, $order),
                    new AdminEmailForNewOrder($order),
                    new SubAdminEmailForNewOrder($order->store->user, $order),
                ])->dispatch();

                return $response;

            });

            return $payment_url;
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

    function getUserOrders(Request $request){
        try {
            $user = auth()->user();
            return $user->orders()->where('order_status', $request->order_status)->latest()->paginate(10);
        } catch (\Throwable $th) {
            throw $th;
        }
    }


}
