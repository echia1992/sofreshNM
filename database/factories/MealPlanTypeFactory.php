<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MealPlanType>
 */
class MealPlanTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            "name" => fake()->randomElement(["breakfast", "dinner", "lunch", "full"]),
            "description" => fake()->text(),
            "image" => [fake()->url()],
            "is_active" => true   
        ];
    }
}
