<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProjectFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_projects(): void
    {
        $admin = User::factory()->create(['role'=>'admin','password'=>bcrypt('x123456')]);
        $token = $admin->createToken('t')->plainTextToken;

        $created = $this->withToken($token)->postJson('/api/projects',[
            'title'=>'P1'
        ])->assertStatus(201)->json('data.id');

        $this->withToken($token)->getJson('/api/projects')->assertOk();
        $this->withToken($token)->getJson("/api/projects/$created")->assertOk();

        $this->withToken($token)->putJson("/api/projects/$created",['title'=>'P2'])->assertOk();
        $this->withToken($token)->deleteJson("/api/projects/$created")->assertOk();
    }
}
