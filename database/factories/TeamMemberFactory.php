<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TeamMember>
 */
class TeamMemberFactory extends Factory
{
    public function definition()
    {
        return [
            'name' => fake()->name(),
            'position' => fake()->randomElement(['Chief Executive Officer', 'Lead Laravel Developer', 'UI/UX Designer', 'Project Manager', 'DevOps Engineer', 'Digital Marketing Lead']),
            'photo' => 'https://i.pravatar.cc/500?img='.fake()->numberBetween(1, 70),
            'biography' => implode("\n\n", fake()->paragraphs(2)),
            'skills' => implode(', ', fake()->randomElements(['Laravel', 'PHP', 'Vue.js', 'Figma', 'AWS', 'Docker', 'Project Management', 'SEO'], 4)),
            'email' => fake()->unique()->safeEmail(),
            'facebook' => 'https://facebook.com/'.fake()->userName(),
            'twitter' => 'https://twitter.com/'.fake()->userName(),
            'linkedin' => 'https://linkedin.com/in/'.fake()->userName(),
            'github' => 'https://github.com/'.fake()->userName(),
            'status' => true,
        ];
    }
}
