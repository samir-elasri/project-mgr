<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\TaskAssignmentService;
use App\Models\{User,Project,Task};
use Illuminate\Foundation\Testing\RefreshDatabase;

class TaskAssignmentServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_assign_valid_user(): void
    {
        $svc = new TaskAssignmentService();
        $creator = User::factory()->create(['role'=>'admin']);
        $assignee = User::factory()->create();
        $project = Project::factory()->create(['created_by'=>$creator->id]);
        $task = Task::factory()->create(['project_id'=>$project->id]);

        $svc->assign($task, $assignee->id);
        $this->assertEquals($assignee->id, $task->fresh()->assigned_to);
    }
}
