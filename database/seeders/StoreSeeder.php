<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\MealPlan;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $stores = Store::factory()
                        ->forUser([
                            'email' => 'subadmin@example.com',
                        ])
                        ->hasAttached(
                            Product::factory()
                                    ->count(10)
                                    ->forUser([
                                        "role" => Constants::ADMIN 
                                    ]),
                                    [
                                        "price" => fake()->numberBetween(1, 4),
                                        "discount" => fake()->numberBetween(1, 3),
                                        "free_delivery" => fake()->boolean(),
                                        "assigned_by" => 1,
                                        "quantity" => fake()->numberBetween(1, 5)
                                    ]
                        )
                        ->hasAttached(
                            MealPlan::factory()
                                    ->count(10),
                                    [
                                        "meal_plan_type_id" => 1,
                                        "price" => fake()->numberBetween(1, 4),
                                        "discount" => fake()->numberBetween(1, 3),
                                        "free_delivery" => fake()->boolean(),
                                        "assigned_by" => 1,
                                        "quantity" => fake()->numberBetween(1, 5)
                                    ]
                        )
                        ->create();
    }
}
