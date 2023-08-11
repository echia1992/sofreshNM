<?php

namespace App\Services\User;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookService
{
    private $orderService;

    private $transactionService;

    public function __construct(
        OrderService $orderService,
        TransactionService $transactionService
    ) {
        $this->orderService = $orderService;
        $this->transactionService = $transactionService;
    }

    public function verifyPaystackWebhook() {
        // if ((strtoupper($_SERVER['REQUEST_METHOD']) != 'POST' ) || !array_key_exists('x-paystack-signature', $_SERVER) )
        //     exit();
        // // Retrieve the request's body
        // $input = @file_get_contents("php://input");
        // define('PAYSTACK_SECRET_KEY', config('services.paystack.secret_key'));

        // // validate event do all at once to avoid timing attack
        // if($_SERVER['HTTP_X_PAYSTACK_SIGNATURE'] !== hash_hmac('sha512', $input, PAYSTACK_SECRET_KEY))
        //     exit();

        // http_response_code(200);

        // parse event (which is json string) as object
        // Do something - that will not take long - with $event
        $input = @file_get_contents('php://input');
        $event = json_decode($input, false);
        $this->verifyTransactionStatus($event);
    }

    public function verifyTransactionStatus($event) {
        Log::info($event->event);
        if ($event->event == 'charge.success') {
            $this->successfulChargeEvent($event->data);
        }
    }

    public function transferEvent($data) {
    }

    public function successfulChargeEvent($data) {
        if ($data->status == 'success') {
            $transaction = $this->transactionService->checkTransactionByReference($data->reference);

            if (is_null($transaction)) {
                return;
            }

            $amount = $data->amount / 100;

            if ($transaction->amount != $amount) {
                return;
            }

            $order = $this->orderService->getOrderById($transaction->order_id);

            DB::transaction(function () use ($order, $transaction) {
                $transaction->update([
                    'status' => Transaction::SUCCESSFUL,
                ]);

                $order->update([
                    'order_status' => Order::COMPLETED,
                ]);
            });
        }
    }
}
