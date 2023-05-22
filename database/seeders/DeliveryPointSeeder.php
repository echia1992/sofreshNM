<?php

namespace Database\Seeders;

use App\Models\DeliveryPoint;
use App\Models\Store;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Log;

class DeliveryPointSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run() {
        $json = file_get_contents(base_path('deliverypoints.json'));
        $delivery_points = json_decode($json);

        foreach ($delivery_points as $delivery_point) {
            DeliveryPoint::create([
                'name' => $delivery_point->name,
                'latitude' => $delivery_point->lat,
                'store_id' => Store::inRandomOrder()->value('id'),
                'longitude' => $delivery_point->lon,
                'price' => $delivery_point->price,
            ]);
        }
    }
}
