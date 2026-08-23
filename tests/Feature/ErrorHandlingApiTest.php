<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ErrorHandlingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_protected_route_without_token_returns_401()
    {
        $response = $this->getJson('/api/dashboard');
        $response->assertStatus(401)
                 ->assertJsonPath('status', 'error')
                 ->assertJsonPath('message', 'Unauthenticated');
    }

    public function test_nonexistent_route_returns_404()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $response = $this->getJson('/api/nonexistent');
        $response->assertStatus(404)
                 ->assertJsonPath('status', 'error')
                 ->assertJsonPath('message', 'Endpoint not found');
    }

    public function test_model_not_found_returns_404()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $response = $this->getJson('/api/projects/999');
        $response->assertStatus(404)
                 ->assertJsonPath('status', 'error')
                 ->assertJsonPath('message', 'Resource not found');
    }

    public function test_validation_failure_returns_422()
    {
        $user = User::factory()->create();
        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/projects', ['name' => '']); // Missing required name
        $response->assertStatus(422)
                 ->assertJsonPath('status', 'error')
                 ->assertJsonPath('message', 'Validation failed')
                 ->assertJsonStructure(['errors' => ['name']]);
    }
}
