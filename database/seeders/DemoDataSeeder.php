<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Project;
use App\Models\Tag;
use App\Models\Task;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create a demo user
        $user = User::create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
            'password' => bcrypt('password'),
        ]);

        // Create demo projects
        $project1 = Project::create([
            'user_id' => $user->id,
            'name' => 'Website Redesign',
            'description' => 'Complete overhaul of company website',
        ]);

        $project2 = Project::create([
            'user_id' => $user->id,
            'name' => 'Mobile App',
            'description' => 'New mobile application development',
        ]);

        // Create demo tags
        $urgent = Tag::create([
            'user_id' => $user->id,
            'name' => 'Urgent',
            'color' => '#ef4444',
        ]);

        $bug = Tag::create([
            'user_id' => $user->id,
            'name' => 'Bug',
            'color' => '#f59e0b',
        ]);

        $feature = Tag::create([
            'user_id' => $user->id,
            'name' => 'Feature',
            'color' => '#10b981',
        ]);

        // Create demo tasks
        $task1 = Task::create([
            'user_id' => $user->id,
            'project_id' => $project1->id,
            'title' => 'Design homepage mockup',
            'description' => 'Create initial design mockup for the new homepage',
            'due_date' => now()->addDays(3),
            'status' => 'in-progress',
        ]);
        $task1->tags()->attach([$feature->id]);

        $task2 = Task::create([
            'user_id' => $user->id,
            'project_id' => $project1->id,
            'title' => 'Fix navigation menu bug',
            'description' => 'Menu not displaying on mobile devices',
            'due_date' => now()->addDays(1),
            'status' => 'todo',
        ]);
        $task2->tags()->attach([$bug->id, $urgent->id]);

        $task3 = Task::create([
            'user_id' => $user->id,
            'project_id' => $project2->id,
            'title' => 'Implement user authentication',
            'description' => 'Add login and registration functionality',
            'due_date' => now()->addDays(5),
            'status' => 'todo',
        ]);
        $task3->tags()->attach([$feature->id]);

        $task4 = Task::create([
            'user_id' => $user->id,
            'project_id' => $project2->id,
            'title' => 'Set up database schema',
            'description' => 'Design and implement database tables',
            'due_date' => now()->subDays(1),
            'status' => 'done',
        ]);

        echo "Demo data created successfully!\n";
        echo "Email: demo@example.com\n";
        echo "Password: password\n";
    }
}
