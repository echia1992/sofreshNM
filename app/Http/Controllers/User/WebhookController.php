<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\Integration\ShiipService;
use App\Services\User\WebhookService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    public function __construct(
        WebhookService $webhookService,
        ShiipService $shiipService
    ) {
        $this->webhookService = $webhookService;
        $this->shiipService = $shiipService;
    }

    public function paystackWebhook()
    {
        Log::info('paystack webhook');
        $this->webhookService->verifyPaystackWebhook();

        return response()->json([
            'success' => true,
        ], 200);
    }

    public function shiipWebhook(Request $request)
    {
        Log::info('paystack webhook');
        $this->webhookService->verifyShiipWebhook();

        return response()->json([
            'success' => true,
        ], 200);
    }
}
