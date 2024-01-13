<?php

namespace App\Services\User;

use App\Jobs\AdminEmailForNewOrder;
use App\Jobs\UserEmailForNewOrder;
use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\Bus;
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

                $user = $order->user;

                Log::info("Payment is successful");

                // chain jobs to dispatch after order is placed
                Bus::chain([
                    new UserEmailForNewOrder($user, $order),
                    new AdminEmailForNewOrder($order),
                    // new SubAdminEmailForNewOrder($order->store, $order),
                ])->dispatch();
            });
        }
    }
}
