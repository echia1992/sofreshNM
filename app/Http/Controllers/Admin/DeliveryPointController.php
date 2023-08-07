<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\DeliveryPointFormRequest;
use App\Http\Resources\Admin\DeliveryPointResource;
use App\Models\DeliveryPoint;
use App\Services\Admin\DeliveryPointService;
use Illuminate\Http\Request;

class DeliveryPointController extends Controller
{
    private $deliveryPointService;
    
    public function __construct(
        DeliveryPointService $deliveryPointService
    ) {
        $this->deliveryPointService = $deliveryPointService;
    }

    public function addDeliveryPoint(DeliveryPointFormRequest $request, DeliveryPoint $deliveryPoint) {
        $delivery_point = $this->deliveryPointService->addDeliveryPoint($request->validated(), $deliveryPoint);

        return DeliveryPointResource::make($delivery_point);
    }

    public function allDeliveryPoints(Request $request) {
        return DeliveryPointResource::collection($this->deliveryPointService->allDeliveryPoints($request));
    }
}
