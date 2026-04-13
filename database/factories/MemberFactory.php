<?php

namespace Database\Factories;

use App\Models\Member;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Member>
 */
class MemberFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $roles = ['Full Stack Developer', 'Backend Developer', 'Frontend Developer', 'DevOps Engineer', 'UI/UX Designer'];
        $name = fake()->name();
        $slug = str(strtolower($name))->slug();

        return [
            'name' => $name,
            'slug' => $slug,
            'role' => fake()->randomElement($roles),
            'tagline' => fake()->sentence(8),
            'bio' => fake()->paragraphs(2, asText: true),
            'profile_image' => 'https://i.pravatar.cc/150?u='.fake()->uuid(),
        ];
    }
}
