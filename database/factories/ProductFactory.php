<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    public function definition()
    {
        $name = Str::title(fake()->unique()->words(2, true)).' Suite';

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'image' => 'https://picsum.photos/seed/product-'.Str::lower(Str::random(8)).'/900/650',
            'short_description' => fake()->sentence(16),
            'full_description' => implode("\n\n", fake()->paragraphs(3)),
            'features' => implode("\n", [
                'Cloud ready and fully responsive',
                'Role-based access and audit logs',
                'Real-time dashboards and reporting',
                'API integrations and webhooks',
            ]),
            'price' => fake()->randomElement([99, 149, 249, 399, 499, 899]),
            'status' => true,
        ];
    }
}
