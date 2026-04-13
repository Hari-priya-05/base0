<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->words(3, asText: true);
        $slug = str(strtolower($title))->slug();
        $techStacks = [
            ['Laravel', 'React', 'MySQL'],
            ['Laravel', 'Vue.js', 'PostgreSQL'],
            ['Next.js', 'TypeScript', 'MongoDB'],
            ['Laravel', 'Tailwind', 'MySQL'],
            ['Node.js', 'React', 'Firebase'],
            ['Laravel', 'Alpine.js', 'SQLite'],
        ];

        return [
            'slug' => $slug,
            'title' => ucwords($title),
            'short_description' => fake()->sentence(12),
            'full_description' => fake()->paragraphs(4, asText: true),
            'tech_stack' => fake()->randomElement($techStacks),
        ];
    }
}
