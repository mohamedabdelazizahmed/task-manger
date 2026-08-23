<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user, 'sanctum');
    }

    public function test_can_create_task_under_own_project()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $response = $this->postJson("/api/projects/{$project->id}/tasks", [
            'title' => 'New Task',
            'status' => 'todo'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.title', 'New Task');
    }

    public function test_cannot_create_task_under_another_user_project()
    {
        $otherUser = User::factory()->create();
        $project = Project::factory()->create(['user_id' => $otherUser->id]);

        $response = $this->postJson("/api/projects/{$project->id}/tasks", [
            'title' => 'Unauthorized Task'
        ]);

        $response->assertStatus(404);
    }

    public function test_can_list_tasks_filtered_by_status()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);
        Task::factory()->create(['project_id' => $project->id, 'status' => 'todo']);
        Task::factory()->create(['project_id' => $project->id, 'status' => 'done']);

        $response = $this->getJson("/api/projects/{$project->id}/tasks?status=todo");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.status', 'todo');
    }

    public function test_can_list_tasks_filtered_by_priority()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);
        Task::factory()->create(['project_id' => $project->id, 'priority' => 'low']);
        Task::factory()->create(['project_id' => $project->id, 'priority' => 'high']);

        $response = $this->getJson("/api/projects/{$project->id}/tasks?priority=high");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.priority', 'high');
    }

    public function test_can_search_tasks_by_title()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);
        Task::factory()->create(['project_id' => $project->id, 'title' => 'Fix bug']);
        Task::factory()->create(['project_id' => $project->id, 'title' => 'Write docs']);

        $response = $this->getJson("/api/projects/{$project->id}/tasks?search=bug");

        $response->assertStatus(200)
                 ->assertJsonCount(1, 'data')
                 ->assertJsonPath('data.0.title', 'Fix bug');
    }

    public function test_can_update_task()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);
        $task = Task::factory()->create(['project_id' => $project->id]);

        $response = $this->putJson("/api/projects/{$project->id}/tasks/{$task->id}", [
            'title' => 'Updated Title'
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.title', 'Updated Title');
    }

    public function test_can_delete_task()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);
        $task = Task::factory()->create(['project_id' => $project->id]);

        $response = $this->deleteJson("/api/projects/{$project->id}/tasks/{$task->id}");
        $response->assertStatus(200);

        $this->getJson("/api/projects/{$project->id}/tasks/{$task->id}")
             ->assertStatus(404);
    }

    public function test_cannot_access_task_through_wrong_project()
    {
        $projectA = Project::factory()->create(['user_id' => $this->user->id]);
        $projectB = Project::factory()->create(['user_id' => $this->user->id]);
        $taskA = Task::factory()->create(['project_id' => $projectA->id]);

        $response = $this->getJson("/api/projects/{$projectB->id}/tasks/{$taskA->id}");

        $response->assertStatus(404);
    }
}
