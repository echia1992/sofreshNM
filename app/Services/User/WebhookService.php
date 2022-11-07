<?php

namespace App\Services\User;

use Illuminate\Support\Facades\Log;

class WebhookService {

    function __construct(CheckOutService $checkOutService)
    {
        $this->checkOutService = $checkOutService;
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
        Log::info($event);
        $this->verifyTransactionStatus($event);
        
    }


    function verifyTransactionStatus($event){
        if($event->event == "transfer.success"){
            Log::info("transactio got here for transfer");
            Log::info($event->data);
            // $this->transferEvent($event->data);
        }

        if($event->event == "charge.success"){
            Log::info("transaction got here for charge");
            Log::info($event->data);
            // $this->chargeEvent($event->data);
        }
        
    }


    function transferEvent($data){
      
    }

    function chargeEvent($data){

    }

    
}