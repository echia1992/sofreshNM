<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Contact>
 */
class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition()
    {
        return [
            'social_media_address' => fake()->address(),
            'main_address' => fake()->address(),
            'main_phone' => fake()->phoneNumber(),
            'contact_us_email_address' => fake()->email(),
            'inquiry_email_address' => fake()->email(),
            'is_active' => fake()->boolean(),
        ];
    }
}
