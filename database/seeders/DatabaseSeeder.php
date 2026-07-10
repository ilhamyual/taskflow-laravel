<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::create([

            'name' => 'Hope',

            'email' => 'hope@gmail.com',

            'password' => Hash::make('password'),
        ]);

        Project::factory(15)
            ->create([
                'user_id' => $user->id,
            ])
            ->each(function ($project) use ($user) {

                Task::factory(rand(15,25))
                    ->create([

                        'user_id' => $user->id,

                        'project_id' => $project->id,

                    ]);

            });
    }
}