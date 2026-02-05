<?php

namespace Feature;

use PHPUnit\Framework\TestCase;

class CreateTaskTest extends TestCase
{
    public function test_create_task_ok()
    {
        $user = User::factory()->create();

        $payload = [
            'title' => 'New task',
            'priority' => 'high',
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
