<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Enums\TaskStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_correct_dashboard_stats()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        // Create projects
        $project1 = Project::factory()->create(['user_id' => $user->id, 'status' => 'active']);
        $project2 = Project::factory()->create(['user_id' => $user->id, 'status' => 'archived']);

        // Create tasks
        Task::factory()->create(['project_id' => $project1->id, 'status' => 'done']);
        Task::factory()->create(['project_id' => $project1->id, 'status' => 'todo']);
        Task::factory()->create([
            'project_id' => $project2->id, 
            'status' => 'in_progress', 
            'due_date' => now()->subDays(1)->toDateString() // Overdue
        ]);

        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(200)
                 ->assertJson([
                     'status' => 'success',
                     'data' => [
                         'total_projects' => 2,
                         'active_projects' => 1,
                         'total_tasks' => 3,
                         'completed_tasks' => 1,
                         'pending_tasks' => 2,
                         'overdue_tasks' => 1,
                     ]
                 ]);
    }

    public function test_stats_are_scoped_to_authenticated_user()
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Project::factory()->create(['user_id' => $user1->id]);
        Project::factory()->create(['user_id' => $user2->id]);

        $this->actingAs($user1, 'sanctum');

        $response = $this->getJson('/api/dashboard');

        $response->assertStatus(200)
                 ->assertJsonPath('data.total_projects', 1);
    }
}
