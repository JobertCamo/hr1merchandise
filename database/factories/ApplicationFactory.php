<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application>
 */
class ApplicationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'job_id' => \App\Models\Job::factory(),
            'first_name' => fake()->firstName(),
            'middle_name' => fake()->lastName(),
            'last_name' => fake()->lastName(),
            'address' => fake()->address(),
            'contact' => fake()->phoneNumber(),
            'gender' => fake()->randomElement(['Male', 'Female', 'Other']),
            'birthdate' => fake()->date(),
            'education' => fake()->sentence(3),
            'resume' => fake()->filePath(),
            'status' => 'Pending',
        ];
    }
}
