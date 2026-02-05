<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class LoginTest extends TestCase
{
    use RefreshDatabase;
    public function test_login_ok()
    {
        $password = '1234567890';
        $user = User::factory()->create(['email' => 'test@gmail.com','password' => bcrypt($password)]);

        $response = $this->postJson('/api/login', [
            'email' =>$user->email,
            'password' =>$password
        ]);

        $response->assertStatus(200)->assertJson([
            'success' => true,
            'message' => 'Logged in successfully',
            'data' => [
                'user' =>[
                    'email' => $user->email
                ]
            ]
        ])
        ->assertJsonStructure([ 'data' => [ 'token' ]]);
    }
}
