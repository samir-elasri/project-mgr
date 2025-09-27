<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User,Project,Task};
use Illuminate\Foundation\Testing\RefreshDatabase;

class CommentFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_comment_on_task(): void
    {
        $admin = User::factory()->create(['role'=>'admin']);
        $user = User::factory()->create();
        $project = Project::factory()->create(['created_by'=>$admin->id]);
        $task = Task::factory()->create(['project_id'=>$project->id]);

        $token = $user->createToken('t')->plainTextToken;

        $this->withToken($token)->postJson("/api/tasks/{$task->id}/comments",[
            'body'=>'hello'
        ])->assertStatus(201);

        $this->withToken($token)->getJson("/api/tasks/{$task->id}/comments")->assertOk();
    }
}
