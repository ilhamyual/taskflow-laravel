<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $tasks = [

            "Design Login Page",
            "Design Dashboard",
            "Fix Navbar",
            "Create Authentication",
            "Implement Forgot Password",
            "Setup Database",
            "Optimize Queries",
            "Create Seeder",
            "Refactor Controller",
            "Build REST API",
            "Deploy to Production",
            "Implement Search",
            "Create User Profile",
            "Fix Responsive Layout",
            "Dark Mode Support",
            "Improve UI Design",
            "Create Notification System",
            "Add Pagination",
            "Write Documentation",
            "Fix Validation Error",
            "Implement Role Permission",
            "Create Settings Page",
            "Optimize Images",
            "Testing Application",
            "Bug Fix",
            "Update README",
            "Integrate Payment Gateway",
            "Export PDF Report",
            "Import Excel Data",
            "Build Analytics Dashboard",

        ];

        return [

            'title' => fake()->randomElement($tasks),

            'description' => fake()->paragraph(),

            'status' => fake()->randomElement([
                'pending',
                'in_progress',
                'completed',
            ]),

            'priority' => fake()->randomElement([
                'low',
                'medium',
                'high',
            ]),

            'due_date' => fake()->dateTimeBetween('-15 days', '+60 days'),

            'created_at' => fake()->dateTimeBetween('-6 months', 'now'),

            'updated_at' => now(),

        ];
    }
}