<?php

namespace App\Services\Admin;

use App\Models\DeliveryPoint;
use Illuminate\Http\Request;
use Throwable;

class DeliveryPointService
{
    private $deliveryPoint;

    public function __construct(DeliveryPoint $deliveryPoint) {
        $this->deliveryPoint = $deliveryPoint;
    }

    public function addDeliveryPoint(array $data, DeliveryPoint $deliveryPoint) {
        try {
            return $this->deliveryPoint->updateOrCreate(
                [
                    'id' => $deliveryPoint?->id,
                ],
                $data
            );
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function allDeliveryPoints(Request $request) {
        try {
            return $this->deliveryPoint->with('store')->paginateData($request);
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    private function usingHaversineFormula($lat1, $lon1, $lat2, $lon2) {
        // distance between latitudes
        // and longitudes
        $dLat = ($lat2 - $lat1) * M_PI / 180.0;
        $dLon = ($lon2 - $lon1) * M_PI / 180.0;

        // convert to radians
        $lat1 = ($lat1) * M_PI / 180.0;
        $lat2 = ($lat2) * M_PI / 180.0;

        // apply formulae
        $a = pow(sin($dLat / 2), 2) + pow(sin($dLon / 2), 2) * cos($lat1) * cos($lat2);

        $rad = 6371;
        $c = 2 * asin(sqrt($a));

        return $rad * $c;
    }

    public function getDeliveryPointByLatAndLon(Request $request) {
        try {
            $deliveryPoints = $this->deliveryPoint
                ->where('is_active', true)
                ->with(['store', 'deliveryPointOnFreeDelivery'])->get();

            $deliveryDetails = $deliveryPoints->map(function ($points) use ($request) {
                $distance = $this->usingHaversineFormula(
                    $request->latitude, $request->longitude,
                    $points->latitude, $points->longitude
                );

                return [
                    'id' => $points->id,
                    'name' => $points->name,
                    'slug' => $points->slug,
                    'price' => $points->price,
                    'store_id' => $points->store->id ?? '',
                    'distance' => $distance,
                    "free_delivery" => $points->deliveryPointOnFreeDelivery == null ? false : true
                ];
            })->sortBy('distance')->first();

            return $deliveryDetails;
        } catch (Throwable $th) {
            throw $th;
        }
    }
}
