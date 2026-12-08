<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Feedback>
 */
class FeedbackFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'rating' => fake()->numberBetween(3, 5),
            'message' => fake()->paragraph(4),
            'status' => fake()->randomElement(['approved', 'approved', 'approved', 'pending', 'rejected']),
        ];
    }
}
