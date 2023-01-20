<?php

namespace App\Services\User;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class WebhookService {

    function __construct(
        OrderService $orderService,
        Transaction $transaction,
        CourierService $courierService
    )
    {
        $this->orderService = $orderService;
        $this->transaction = $transaction;
        $this->courierService = $courierService;
    }

    function verifyPaystackWebhook(){
      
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
        $input = @file_get_contents("php://input");
        $event = json_decode($input, false);
        $this->verifyTransactionStatus($event);
        
    }

    function verifyShiipWebhook(){
        $input = @file_get_contents("php://input");
        $data = json_decode($input, false);
        $this->courierService->trackShipment($data);
    }


    function verifyTransactionStatus($event){
        if($event->event == "charge.success"){
            $this->chargeEvent($event->data);
        }
    }


    function transferEvent($data){
      
    }

    function chargeEvent($data){
        $courierService = App::make(CourierService::class);
    
        if($data->status == "success"){
            Log::info('it got here');
            Log::info($data->reference);
            $transaction = $this->checkTransactionByReference($data->reference);
            if(is_null($transaction)){
                Log::info($data->amount);
                Log::info('no transaction found');
                return;
            }

           
            $amount = $data->amount / 100;

            if($transaction->amount != $amount){
                return;
            }

            $order = $this->orderService->getOrderById(
                $transaction->order_id
            );

            DB::transaction(function () use($order, $transaction) {

                $transaction->update([
                    "status" => Transaction::SUCCESSFUL
                ]);

                $order->update([
                    "payment_status" => Order::PAID
                ]);

            });

            if($order->delivery_type === Order::ORDER){
                $courierService->initiateDelivery($order->id);
            }

        }
    }

    function checkTransactionByReference($reference){
        try {
            Log::info($reference);
            return $this->transaction->where('reference', $reference)
                                     ->where('status', Transaction::PENDING)->first();

        } catch (\Throwable $th) {
            throw $th;
        }

    }

    
}