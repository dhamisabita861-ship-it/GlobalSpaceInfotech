<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Service>
 */
class ServiceFactory extends Factory
{
    public function definition()
    {
        $title = Str::title(fake()->unique()->words(2, true)).' Solutions';
        $features = [
            'Dedicated project manager and transparent reporting',
            'Responsive, accessible and mobile-first interfaces',
            'Secure architecture with automated testing',
            'Ongoing maintenance and performance monitoring',
            'Scalable infrastructure ready for growth',
        ];

        shuffle($features);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'icon' => fake()->randomElement(['bi-code-slash', 'bi-phone', 'bi-diagram-3', 'bi-palette', 'bi-cloud', 'bi-shield-check']),
            'image' => 'https://picsum.photos/seed/service-'.Str::lower(Str::random(8)).'/900/650',
            'short_description' => fake()->sentence(18),
            'full_description' => implode("\n\n", fake()->paragraphs(3)),
            'features' => implode("\n", array_slice($features, 0, 4)),
            'status' => true,
        ];
    }
}
