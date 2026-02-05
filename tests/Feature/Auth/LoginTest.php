<?php

namespace Feature\Auth;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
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
            'message' => 'Login successfully',
            'data' => [
                'user' =>[
                    'email' => $user->email
                ]
            ]
        ])
        ->assertJsonStructure([ 'data' => [ 'token' ]]);
    }
}
