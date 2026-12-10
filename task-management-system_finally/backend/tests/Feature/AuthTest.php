<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_returns_token_and_user(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Tester',
            'email' => 'tester@example.com',
            'password' => 'password',
            'role' => 'employee',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token','user' => ['_id','name','email','role']]);
    }
}


