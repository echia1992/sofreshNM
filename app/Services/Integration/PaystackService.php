<?php

namespace App\Services\Integration;

use Illuminate\Support\Facades\Http;

class PaystackService
{
    public function initializeTransaction($data)
    {
        try {
            return Http::paystack()->post('/transaction/initialize', $data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
