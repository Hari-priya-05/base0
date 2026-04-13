<?php

namespace Database\Factories;

use App\Models\SocialLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SocialLink>
 */
class SocialLinkFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $username = fake()->username();

        return [
            'github' => 'https://github.com/'.$username,
            'linkedin' => 'https://linkedin.com/in/'.str_replace('_', '-', $username),
            'email' => fake()->email(),
        ];
    }
}
