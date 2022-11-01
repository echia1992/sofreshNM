<?php

namespace Database\Seeders;

use App\Models\MealPlanType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class MealPlanTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $meal_plan_type = MealPlanType::factory()
                            ->count(4)
                            ->state(new Sequence(
                                ['name' => 'breakfast'],
                                ['name' => 'lunch'],
                                ['name' => 'dinner'],
                                ['name' => 'full'],
                            ))
                            ->create();
    }
}
