<?php

namespace App\Services\User;

use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class WebhookService {

    function __construct(
        CheckOutService $checkOutService,
        Transaction $transaction
    )
    {
        $this->checkOutService = $checkOutService;
        $this->transaction = $transaction;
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
        Log::info("Event is here");

        $this->verifyTransactionStatus($event);
        
    }


    function verifyTransactionStatus($event){
        if($event->event == "charge.success"){
            Log::info('transaction got here for charge');
            $this->chargeEvent($event->data);
        }
    }


    function transferEvent($data){
      
    }

    function chargeEvent($data){
        Log::info('inside charge event function');
        if($data->status == "success"){
            Log::info($data->reference);
            $transaction = $this->checkTransactionByReference($data->reference);
            Log::info($transaction);

            if(is_null($transaction)){
                Log::info('transaction not found');
                return;
            }

            if($transaction->amount == $data->amount){

                $check_out = $this->checkOutService->getCheckoutById(
                    $transaction->check_out_id
                );

               DB::transaction(function () use($check_out, $transaction) {

                    $check_out->update([
                        "status" => "paid"
                    ]);

                    $transaction->update([
                        "status" => "successful"
                    ]);

               });
            }

        }
    }

    function checkTransactionByReference($reference){
        Log::info('inside transaction function');
        $transaction = $this->transaction->where('reference', $reference)
                    ->where('status', 'pending')
                    ->first();
        Log::info($transaction);
        return $transaction;

    }

    
}