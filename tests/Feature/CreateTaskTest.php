<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class CreateTaskTest extends TestCase
{
    use RefreshDatabase;
    public function test_create_task_ok()
    {
        $user = User::factory()->create();

        $payload = [
            'title' => 'New task',
            'priority' => 'high',
            'user_id' => $user->id,
            'status' => 'pending',
        ];

        $response = $this->actingAs($user, 'sanctum')
            ->postJson('/api/tasks', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New task',
            'user_id' => $user->id,
        ]);
    }

}
