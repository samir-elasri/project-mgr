<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\{User,Project,Task};
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_create_and_update_task(): void
    {
        $admin = User::factory()->create(['role'=>'admin']);
        $manager = User::factory()->create(['role'=>'manager']);
        $user = User::factory()->create(['role'=>'user']);

        $project = Project::factory()->create(['created_by'=>$admin->id]);

        $token = $manager->createToken('t')->plainTextToken;

        $taskId = $this->withToken($token)->postJson("/api/projects/{$project->id}/tasks",[
            'title'=>'T1','assigned_to'=>$user->id
        ])->assertStatus(201)->json('data.id');

        $this->withToken($token)->putJson("/api/tasks/$taskId",[
            'status'=>'in-progress'
        ])->assertOk();
    }

    public function test_assigned_user_can_update_their_task(): void
    {
        $admin = User::factory()->create(['role'=>'admin']);
        $assignee = User::factory()->create(['role'=>'user']);
        $project = Project::factory()->create(['created_by'=>$admin->id]);
        $task = Task::factory()->create(['project_id'=>$project->id,'assigned_to'=>$assignee->id]);

        $token = $assignee->createToken('t')->plainTextToken;
        $this->withToken($token)->putJson("/api/tasks/{$task->id}",['status'=>'done'])->assertOk();
    }
}
