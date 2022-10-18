<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Store>
 */
class StoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            "name" => "Store".fake()->randomNumber(),
            "email" => fake()->email(),
            "phone_no" => fake()->phoneNumber(),
            "image" => fake()->url(),
            "store_map_url" => fake()->url(),
            "is_active" => true,
            "longitude" => fake()->randomNumber(),
            "latitude" => fake()->randomNumber(),
        ];
    }
}
