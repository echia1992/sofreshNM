<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\User\WebhookService;
use Illuminate\Http\Request;

class WebhookController extends Controller
{

    function __construct(WebhookService $webhookService)
    {
        $this->webhookService = $webhookService;
    }

    function paystackWebhook(){
        return $this->webhookService->verifyPaystackWebhook();
        return response()->json([
            "success" => true
        ] ,200);
    }


    function shiipWebhook(){
        
    }
}
