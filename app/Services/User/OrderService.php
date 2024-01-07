<?php

namespace App\Services\User;

use App\Constants\Constants;
use App\Enums\CouponTypeEnum;
use App\Jobs\AdminEmailForNewOrder;
use App\Jobs\SubAdminEmailForNewOrder;
use App\Jobs\UserEmailForNewOrder;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductStore;
use App\Models\Transaction;
use App\Models\User;
use App\Services\Admin\CouponService;
use App\Services\Integration\PaystackService;
use App\Traits\PercentageCalculation;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderService
{
    use PercentageCalculation;

    private $order;

    private $cartService;

    private $productStore;

    private $product;

    private $transactionService;

    private $coupon;

    private $couponService;

    public function __construct(
        Order $order,
        CartService $cartService,
        ProductStore $productStore,
        Product $product,
        TransactionService $transactionService,
        Coupon $coupon,
        CouponService $couponService
    ) {
        $this->order = $order;
        $this->cartService = $cartService;
        $this->productStore = $productStore;
        $this->product = $product;
        $this->transactionService = $transactionService;
        $this->coupon = $coupon;
        $this->couponService = $couponService;
    }

    public function generateReference($length)
    {
        try {
            $reference = Str::random($length);
            $check_referenece = $this->getOrderByReference($reference);
            if ($check_referenece) {
                return $this->generateReference($length);
            }

            return $reference;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    private function addOrder($user, $order_data)
    {
        return $user->orders()->create($order_data);
    }

    public function createOrder($data, $cart_ids, $user)
    {
        try {
            $order_data = $data['order'];

            $customer_data = $data['order']['customer_data'] ?? '';

            $recipient = $data['order']['recipient'] ?? '';


            // get all cart by there ids and sum the total amount
            $cart = $this->cartService->getCartById($cart_ids);

            $extras = $cart->pluck('extras')->flatten(1);

            // sum the total amount of extra(s) in a product
            $extras_amount = $extras->sum('total_amount');

            // sum the actual amount of the product(s)
            $cart_amount = $cart->sum('total_amount');

            // sum the total product cost and the extras cost
            $total_cart_amount = $cart_amount + $extras_amount;

            $payment_url = DB::transaction(function () use (
                $cart_ids,
                $data,
                $user,
                $order_data,
                $total_cart_amount,
                $cart,
                $customer_data,
                $recipient
            ) {
                $delivery_fee = $order_data['delivery_fee'] ?? null;


                if (!is_null($order_data['coupon_code'])) {
                    $coupon = $this->coupon->where('code', $order_data['coupon_code'])
                        ->where('is_active', true)->firstOrFail();

                    if ($coupon->type->value == 'order') {

                        $total_cart_amount = $this->couponService->calculateCoupon(
                            $coupon,
                            $total_cart_amount
                        );
                    }

                    if ($coupon->type->value == 'delivery') {
                        if (!is_null($delivery_fee)) {
                            $delivery_fee = $this->couponService->calculateCoupon(
                                $coupon,
                                $order_data['delivery_fee']
                            );
                        }
                    }
                }

                // create order
                $other_order_data = [
                    'carts_id' => $cart_ids,
                    'total_amount' => $total_cart_amount,
                    'reference' => $this->generateReference(20),
                    'delivery_fee' => $delivery_fee,
                    'delivery_address' => $order_data['delivery_address'] ?? null,
                    'meta' => ["recipient" => $recipient]
                ];
                $order = $this->addOrder($user, array_merge($order_data, $other_order_data));

                // create order details and order details extras if theres any
                $order_details = $order->orderDetails()->createMany($cart->toArray());
                $order_details->each(function ($order_detail) {
                    // create extra order details if theres any
                    if (Arr::exists($order_detail, 'extras')) {
                        $extras = $order_detail['extras'];
                        $order_detail->extraOrders()->createMany($extras);
                    }
                });

                //update customer info
                if (!empty($customer_data)) {
                    $user->update([
                        'meta' => $customer_data,
                    ]);
                }

                //update cart to inactive
                $cart->each(fn ($item) => $item->update(['is_active' => false]));

                // $delivery_fee = $order_data['delivery_fee'] ?? 0;

                //transaction
                $total_amount = ($total_cart_amount + $delivery_fee) * 100;
                $data = [
                    'email' => $user->email,
                    'amount' => $total_amount,
                    'callback_url' => config('services.paystack.callback_url'),
                ];

                //initialize transaction
                $response = $this->initializeTranaction($data);
                $response_data = json_decode($response, false);

                //create transaction
                $transaction_data = [
                    'order_id' => $order->id,
                    'reference' => $response_data->data->reference,
                    'access_code' => $response_data->data->access_code,
                    'amount' => $total_cart_amount + $delivery_fee,
                    'status' => Transaction::PENDING,
                ];
                $this->transactionService->addTransaction($user, $transaction_data);

                // chain jobs to dispatch after order is placed
                Bus::chain([
                    new UserEmailForNewOrder($user, $order),
                    new AdminEmailForNewOrder($order),
                    // new SubAdminEmailForNewOrder($order->store, $order),
                ])->dispatch();

                return $response;
            });

            return $payment_url;
        } catch (\Throwable $th) {
            throw $th;
        }
    }


    function calculateCoupon($coupon_code, $amount)
    {

        $coupon = $this->coupon->where('code', $coupon_code)
            ->where('is_active', true)->firstOrFail();
    }

    public function checkIfStoreHasProduct($cart_ids, $store)
    {
        try {
            $carts = $this->cartService->getCartById($cart_ids);
            foreach ($carts as $cart) {
                $check_product = $this->productStore->where('store_id', $store)
                    ->where('product_id', $cart['product_id'])
                    ->first();

                $product = $this->product->where('id', $cart['product_id'])->first();
                $message = "This store does not have $product->name in stock";

                if (is_null($check_product)) {
                    return [
                        'message' => $message,
                    ];
                }

                if ($cart['quantity'] > $check_product->quantity) {
                    $message = "This store does not have $product->name of this quantity in stock";

                    return [
                        'message' => $message,
                    ];
                }
            }
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getOrderById($id)
    {
        try {
            return $this->order->where('id', $id)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function initializeTranaction($data)
    {
        $paystack = App::make(PaystackService::class);

        return $paystack->initializeTransaction($data);
    }

    public function getOrderByReference($reference)
    {
        try {
            return $this->order->where('reference', $reference)->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getUserOrders(Request $request)
    {
        try {
            $user = auth()->user();

            return $user->orders()->where('order_status', $request->order_status)->latest()->paginate(10);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
