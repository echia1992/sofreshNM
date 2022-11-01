<?php

namespace Database\Factories;

use App\Models\MealPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MealPlan>
 */
class MealPlanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            "name" => "mealplan-".fake()->randomNumber,
            "description" => fake()->text(),
            "price" => fake()->numberBetween(1000, 4000),
            "meal_plan_type_id" => fake()->numberBetween(1, 4),
            "image" => [fake()->url()],
            "is_active" => fake()->boolean()    
        ];
    }
}
