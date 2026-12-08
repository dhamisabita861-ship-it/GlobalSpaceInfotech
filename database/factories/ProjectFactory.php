<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    public function definition()
    {
        $name = Str::title(fake()->unique()->words(3, true));
        $technologies = [
            'Laravel, PHP, MySQL, Bootstrap',
            'React, TypeScript, Node.js',
            'Flutter, Firebase, REST API',
            'Vue.js, Tailwind CSS, Laravel',
            'AWS, Docker, PostgreSQL',
            'Laravel, Livewire, Alpine.js',
        ];

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'description' => implode("\n\n", fake()->paragraphs(2)),
            'image' => 'https://picsum.photos/seed/project-'.Str::lower(Str::random(8)).'/1000/700',
            'category' => fake()->randomElement(['Web Application', 'Mobile App', 'E-Commerce', 'Cloud Platform', 'UI/UX Design', 'Enterprise Software']),
            'technologies' => fake()->randomElement($technologies),
            'customer_id' => Customer::factory(),
            'project_url' => fake()->boolean(60) ? 'https://example.com/projects/'.Str::slug($name) : null,
            'completion_date' => fake()->dateTimeBetween('-2 years', 'now'),
            'status' => true,
        ];
    }
}
