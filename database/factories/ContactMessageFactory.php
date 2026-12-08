<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ContactMessage>
 */
class ContactMessageFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'phone' => fake()->phoneNumber(),
            'subject' => fake()->randomElement(['Project inquiry', 'Website redesign', 'Software maintenance', 'Cloud migration', 'Partnership opportunity']),
            'message' => fake()->paragraph(6),
            'status' => fake()->randomElement(['new', 'new', 'read', 'replied']),
        ];
    }
}
