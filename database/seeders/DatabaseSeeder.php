<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::factory()->create([
            'name' => 'Admin Base0',
            'email' => 'admin@base0.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Create 6 members with their relationships
        \App\Models\Member::factory(6)
            ->has(\App\Models\Internship::factory(2))
            ->has(\App\Models\SocialLink::factory(1))
            ->create();

        // Create projects - mix of member-assigned and unassigned
        $members = \App\Models\Member::all();

        // KR Learn LMS - main project
        \App\Models\Project::create([
            'member_id' => $members->first()->id,
            'slug' => 'kr-learn-lms',
            'title' => 'KR Learn LMS',
            'short_description' => 'A comprehensive Learning Management System built with modern technologies.',
            'full_description' => 'KR Learn LMS is a full-featured Learning Management System designed for educational institutions. It provides course management, student tracking, assessment tools, and real-time collaboration features. Built with Laravel backend and React frontend, it offers a seamless experience for both instructors and students.',
            'tech_stack' => ['Laravel', 'React', 'MySQL', 'Redis', 'AWS'],
        ]);

        // Additional projects
        $projectTitles = [
            'E-Commerce Platform',
            'Real-time Chat Application',
            'Project Management Tool',
            'Analytics Dashboard',
            'Mobile App Backend',
            'Cloud Storage Solution',
            'Social Media API',
        ];

        foreach ($projectTitles as $title) {
            \App\Models\Project::create([
                'member_id' => $members->random()->id,
                'slug' => str(strtolower($title))->slug(),
                'title' => $title,
                'short_description' => 'A powerful solution for '.strtolower($title),
                'full_description' => fake()->paragraphs(4, asText: true),
                'tech_stack' => fake()->randomElement([
                    ['Laravel', 'Vue.js', 'PostgreSQL'],
                    ['Next.js', 'TypeScript', 'MongoDB'],
                    ['Node.js', 'React', 'Firebase'],
                ]),
            ]);
        }
    }
}
