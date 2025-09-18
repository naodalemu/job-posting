<?php

namespace Database\Factories;

use App\Models\Employer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Job>
 */
class JobFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employer_id' => Employer::factory(),
            'title' => fake()->jobTitle,
            'salary' => fake()->randomElement(['$50,000 USD', '$90,000 USD', '$20,000 USD', '$150,000 USD', '€70,000 EUROS', '£30,000 POUNDS', '£55,000 POUNDS', '£300,000 POUNDS', '£190,000 POUNDS', '£64,000 POUNDS', '€120,000 EUROS', '€80,000 EUROS', '€100,000 EUROS', '€200,000 EUROS']),
            'location' => fake()->randomElement(['Remote', 'On Site']),
            'schedule' => fake()->randomElement(['Full Time', 'Part Time']),
            'url' => fake()->url,
            'featured' => fake()->boolean
        ];
    }
}
