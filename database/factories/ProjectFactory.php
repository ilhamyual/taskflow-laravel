<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $projects = [

            "TaskFlow Dashboard",
            "E-Commerce Website",
            "Inventory Management",
            "Hospital Management",
            "School Information System",
            "Personal Portfolio",
            "Coffee Shop Website",
            "Company Landing Page",
            "CRM Dashboard",
            "Learning English",
            "YouTube Automation",
            "Laravel API",
            "Restaurant POS",
            "Online Course Platform",
            "Expense Tracker",
            "Productivity Tracker",
            "AI Content Generator",
            "Book Management",
            "Employee Attendance",
            "Travel Planner"

        ];

        return [

            'name' => fake()->randomElement($projects),

            'description' => fake()->sentence(10),

            'status' => fake()->randomElement([
                'pending',
                'in_progress',
                'completed',
            ]),

        ];
    }
}