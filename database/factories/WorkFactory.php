<?php

namespace Database\Factories;

use App\Models\Employer;
use App\Models\Work;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Work>
 */
class WorkFactory extends Factory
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
            'title'       => fake()->jobTitle,
            'salary'      => fake()->randomElement(['6 LPA', '3 LPA', '8 LPA']),
            'location'    => 'Remote',
            'schedule'    => 'Full Time',
            'url'         => fake()->url,
            'featured'    => false
        ];
    }
}
