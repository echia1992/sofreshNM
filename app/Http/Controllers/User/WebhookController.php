<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\WebhookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{

    function __construct(WebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    function paystackWebhook(){
        Log::info("paystack here");
        $this->webhookService->verifyPaystackWebhook();
        return response()->json([
            "success" => true
        ] ,200);
    }


    function shiipWebhook(){
        
    }
}
