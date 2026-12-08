<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    public function definition()
    {
        $company = Str::title(fake()->unique()->words(2, true)).' '.fake()->randomElement(['Group', 'Labs', 'Industries', 'Hospitality', 'Finance']);

        return [
            'company_name' => $company,
            'logo' => 'https://picsum.photos/seed/client-'.Str::lower(Str::random(8)).'/320/160',
            'website' => 'https://www.'.Str::slug($company).'.com',
            'description' => fake()->sentence(18),
            'contact_person' => fake()->name(),
            'status' => true,
        ];
    }
}
