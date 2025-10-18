<?php

namespace Database\Factories;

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
            'title' => fake()->jobTitle(),
            'job_type' => fake()->randomElement(['Full-Time', 'Part-Time', 'Internship']),
            'job_sched' => fake()->randomElement(['Full-time', 'Part-time', 'Contract']),
            'description' => fake()->paragraph(),
            'requirements' => fake()->paragraph(),
            'location' => fake()->city(),
            'salary' => fake()->numberBetween(30000, 120000),
        ];
    }
}
