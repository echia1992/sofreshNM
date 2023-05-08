<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            "name" => "product" . fake()->randomNumber,
            "description" => fake()->text,
            "image" => [fake()->url()],
            "is_active" => true,
            "price" => fake()->numberBetween(0, 4),
            "discount" => fake()->numberBetween(0, 3)
        ];
    }
}
