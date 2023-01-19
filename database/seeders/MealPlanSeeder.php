<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\MealPlan;
use App\Models\Product;
use Database\Factories\MealPlanFactory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MealPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = MealPlan::factory()
                                ->hasAttached(
                                    Product::factory()
                                        ->count(10)
                                        ->forUser([
                                            "role" => Constants::ADMIN 
                                        ]),
                                        ["meal_plan_type_id" => fake()->numberBetween(1, 4)]
                                        
    
                                )
                                ->create();
    }
}
