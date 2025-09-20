<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
// Create sample projects
        $personal = Project::create([
            'name' => 'Personal',
        ]);

        $work = Project::create([
            'name' => 'Work',
        ]);

        // Add tasks to Personal project
        Task::create([
            'name' => 'Buy groceries',
            'description' => 'Milk, eggs, bread, fruits',
            'priority' => 1,
            'project_id' => $personal->id,
        ]);

        Task::create([
            'name' => 'Workout',
            'description' => '30-minute cardio session',
            'priority' => 2,
            'project_id' => $personal->id,
        ]);

        // Add tasks to Work project
        Task::create([
            'name' => 'Finish report',
            'description' => 'Prepare monthly performance report',
            'priority' => 1,
            'project_id' => $work->id,
        ]);

        Task::create([
            'name' => 'Team meeting',
            'description' => 'Discuss project milestones',
            'priority' => 2,
            'project_id' => $work->id,
        ]);
    }
}
