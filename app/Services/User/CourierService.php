<?php

namespace App\Services\User;

use App\Models\Courier;
use App\Models\Shipment;
use App\Services\Integration\ShiipService;
use Illuminate\Support\Facades\Log;

class CourierService
{
    public function __construct(
        Courier $courier,
        ShiipService $shiipService,
        Shipment $shipment,
    ) {
        $this->courier = $courier;
        $this->shiipService = $shiipService;
        $this->shipment = $shipment;
    }

    public function createCourier($data)
    {
        try {
            return $this->courier->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function getCourierByOrderId($order_id)
    {
        try {
            return $this->courier->where('order_id', $order_id)
                                    ->where('is_active', true)
                                    ->first();
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function initiateDelivery($order_id)
    {
        try {
            $courier_data = $this->getCourierByOrderId($order_id);
            $shiipment_data = [
                'redis_key' => $courier_data->redis_key,
                'user_id' => 14,
                'rate_id' => $courier_data->rate_id,
                'platform' => 'web2',
                'meta' => [
                    'user_id' => $courier_data->user_id,
                    'courier_id' => $courier_data->id,
                ],
            ];

            $ship = $this->shiipService->bookShipment($shiipment_data);
            $data = json_decode($ship, false);

            $shipment_data = [
                'user_id' => $courier_data->user_id,
                'courier_id' => $courier_data->courier_id,
                'shipment_id' => $data->data->shipmentId,
            ];
            $this->createShiipment($shipment_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function createShiipment($data)
    {
        try {
            return $this->shipment->create($data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function trackShipment($data)
    {
        try {
            $reference = $data->shipment->data->reference;
            Log::info($reference);
            $track_data = $this->shiipService->trackShipment($reference);
            print_r($track_data);
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
