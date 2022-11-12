<?php

namespace App\Services\User;

use App\Models\CheckOut;
use App\Models\Transaction;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


class WebhookService {

    function __construct(
        CheckOutService $checkOutService,
        Transaction $transaction,
        CourierService $courierService
    )
    {
        $this->checkOutService = $checkOutService;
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
            $reference = (string)$data->reference;
            $transaction = Transaction::where('reference', '=', $reference)->first();
            // Log::info($transaction);
            print_r(json_decode($transaction));
            if(is_null($transaction)){
                Log::info($data->amount);
                Log::info('no transaction found');
                return;
            }
            Log::info("transaction found");
            Log::info($transaction->amount);
            $amount = $data->amount / 100;
            Log::info($amount);
            if($transaction->amount == $amount){

                $check_out = $this->checkOutService->getCheckoutById(
                    $transaction->check_out_id
                );

               DB::transaction(function () use($check_out, $transaction) {

                    $transaction->update([
                        "status" => Transaction::SUCCESSFUL
                    ]);

                    $check_out->update([
                        "payment_status" => CheckOut::PAID
                    ]);

               });

               if($check_out->delivery_type === CheckOut::ORDER){
                    $courierService->initiateDelivery($check_out->id);
               }

            }

        }
    }

    function checkTransactionByReference($reference){
        try {
            Log::info($reference);
            return Transaction::where('reference', $reference)->first();
        } catch (\Throwable $th) {
            throw $th;
        }

    }

    
}