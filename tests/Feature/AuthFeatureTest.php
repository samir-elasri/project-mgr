<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_and_login_and_me_and_logout(): void
    {
        $reg = $this->postJson('/api/register',[
            'name'=>'John','email'=>'john@example.com','password'=>'secret12'
        ])->assertStatus(201);

        $login = $this->postJson('/api/login',[
            'email'=>'john@example.com','password'=>'secret12'
        ])->assertOk();

        $token = $login->json('token');

        $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/me')->assertOk();

        $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/logout')->assertOk();
    }
}
