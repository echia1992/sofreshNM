<?php

namespace App\Services\Integration;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ShiipAuthService {

    function __invoke()
    {
        try {
            $data = [
                "email_phone" => config('services.shiip.email_phone'),
                "password" => config('services.shiip.password')
            ];
            $response = Http::shiip()->post('/auth/login', $data);
            return $response['data']['token'];
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}