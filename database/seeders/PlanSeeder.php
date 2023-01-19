<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $plan_type = Plan::factory()
                            ->count(2)
                            ->state(new Sequence(
                                ['name' => 'Meal Plan'],
                                ['name' => 'Detox Plan']
                            ))
                            ->create();
    }
}
