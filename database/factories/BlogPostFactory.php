<?php

namespace Database\Factories;

use App\Models\BlogCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BlogPost>
 */
class BlogPostFactory extends Factory
{
    public function definition()
    {
        $title = Str::title(fake()->unique()->words(6, true));

        return [
            'blog_category_id' => BlogCategory::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'featured_image' => 'https://picsum.photos/seed/post-'.Str::lower(Str::random(8)).'/1000/650',
            'excerpt' => fake()->sentence(24),
            'content' => implode("\n\n", fake()->paragraphs(6)),
            'author' => fake()->name(),
            'status' => true,
            'published_at' => fake()->dateTimeBetween('-6 months', 'now'),
        ];
    }
}
