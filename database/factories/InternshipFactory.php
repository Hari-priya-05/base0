<?php

namespace Database\Factories;

use App\Models\Internship;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Internship>
 */
class InternshipFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $companies = ['TechCorp', 'Digital Solutions', 'StartupXYZ', 'CloudSystems', 'DevTools Inc', 'InnovateLabs'];
        $roles = ['Junior Developer', 'Full Stack Developer', 'Backend Developer', 'Frontend Developer', 'QA Engineer'];

        return [
            'company' => fake()->randomElement($companies),
            'role' => fake()->randomElement($roles),
            'duration' => fake()->randomElement(['3 months', '6 months', '1 year', '18 months']),
            'description' => fake()->paragraphs(2, asText: true),
        ];
    }
}
