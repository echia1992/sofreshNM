<?php

namespace Database\Seeders;

use App\Constants\Constants;
use App\Models\MealPlan;
use App\Models\Product;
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
                                ->count(10)
                                ->has(
                                    Product::factory()
                                            ->forUser([
                                                "role" => Constants::ADMIN 
                                            ])
                                )
                                ->create();
    }
}
