<?php

namespace Tests\Unit;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_belongs_to_user()
    {
        $user = User::factory()->create();
        $project = Project::create(['user_id' => $user->id, 'name' => 'p1']);
        $task = Task::create([
            'user_id' => $user->id, 
            'project_id' => $project->id,
            'title' => 't1', 
            'due_date' => now(), 
            'status' => 'todo'
        ]);

        $this->assertTrue($task->user->is($user));
    }

    public function test_it_belongs_to_project()
    {
        $user = User::factory()->create();
        $project = Project::create(['user_id' => $user->id, 'name' => 'p1']);
        $task = Task::create([
            'user_id' => $user->id, 
            'project_id' => $project->id,
            'title' => 't1', 
            'due_date' => now(), 
            'status' => 'todo'
        ]);

        $this->assertTrue($task->project->is($project));
    }
}
