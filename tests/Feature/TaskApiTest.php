<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_tasks()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Test Project'
        ]);

        Task::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'title' => 'Task 1',
            'due_date' => now()->addDays(1),
            'status' => 'todo'
        ]);

        $response = $this->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Test Project']) 
            ->assertJsonStructure([
                '*' => [
                    'id', 'title', 'project' => ['id', 'name'], 'tags'
                ]
            ]);
    }

    public function test_user_can_create_task()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Test Project'
        ]);

        $data = [
            'title' => 'New Task',
            'project_id' => $project->id,
            'due_date' => now()->addDays(2)->toIso8601String(),
            'status' => 'todo',
            'tags' => [] // Optional
        ];

        $response = $this->postJson('/api/tasks', $data);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'New Task']);
        
        $this->assertDatabaseHas('tasks', ['title' => 'New Task']);
    }

    public function test_user_can_update_task()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Test Project'
        ]);

        $task = Task::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'title' => 'Old Title',
            'due_date' => now(),
            'status' => 'todo'
        ]);

        $response = $this->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated Title'
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Updated Title']);
    }

    public function test_user_can_delete_task()
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $project = Project::create([
            'user_id' => $user->id,
            'name' => 'Test Project'
        ]);

        $task = Task::create([
            'user_id' => $user->id,
            'project_id' => $project->id,
            'title' => 'To Delete',
            'due_date' => now(),
            'status' => 'todo'
        ]);

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(204);
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }
}
