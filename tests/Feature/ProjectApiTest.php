<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $this->actingAs($this->user, 'sanctum');
    }

    public function test_can_create_project()
    {
        $response = $this->postJson('/api/projects', [
            'name' => 'New Project',
            'description' => 'Test Desc',
            'status' => 'active'
        ]);

        $response->assertStatus(201)
                 ->assertJsonPath('data.name', 'New Project');
    }

    public function test_can_update_project()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $response = $this->putJson('/api/projects/' . $project->id, [
            'name' => 'Updated Name'
        ]);

        $response->assertStatus(200)
                 ->assertJsonPath('data.name', 'Updated Name');
    }

    public function test_can_delete_project()
    {
        $project = Project::factory()->create(['user_id' => $this->user->id]);

        $response = $this->deleteJson('/api/projects/' . $project->id);
        $response->assertStatus(200);

        $this->getJson('/api/projects/' . $project->id)
             ->assertStatus(404);
    }
}
