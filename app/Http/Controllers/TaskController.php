<?php

namespace App\Http\Controllers;

use App\Models\{Project,Task,User};
use App\Services\TaskAssignmentService;
use App\Jobs\SendTaskAssignedEmail;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function byProject(Project $project, Request $r) {
        $tasks = $project->tasks()
            ->filterByStatus($r->query('status'))
            ->searchByTitle($r->query('title'))
            ->with('assignee:id,name,email')
            ->paginate(10);
        return response()->json($tasks);
    }

    public function show(Task $task) {
        return response()->json(['data'=>$task->load('project','assignee')]);
    }

    public function store(Project $project, Request $r, TaskAssignmentService $svc) {
        $data = $r->validate([
            'title'=>'required|string',
            'description'=>'nullable|string',
            'due_date'=>'nullable|date',
            'assigned_to'=>'nullable|exists:users,id'
        ]);
        $data['project_id'] = $project->id;
        $task = Task::create($data);

        if (isset($data['assigned_to'])) {
            $svc->assign($task, $data['assigned_to']);
            SendTaskAssignedEmail::dispatch($task->id);
        }

        return response()->json(['data'=>$task,'message'=>'Created'],201);
    }

    public function update(Task $task, Request $r, TaskAssignmentService $svc) {
        $data = $r->validate([
            'title'=>'sometimes|required|string',
            'description'=>'nullable|string',
            'status'=>'in:pending,in-progress,done',
            'due_date'=>'nullable|date',
            'assigned_to'=>'nullable|exists:users,id'
        ]);

        $task->update(collect($data)->except('assigned_to')->toArray());

        if ($r->has('assigned_to')) {
            $svc->assign($task, $data['assigned_to'] ?? null);
            if ($data['assigned_to']) {
                SendTaskAssignedEmail::dispatch($task->id);
            }
        }

        return response()->json(['data'=>$task->refresh(),'message'=>'Updated']);
    }

    public function destroy(Task $task) {
        $task->delete();
        return response()->json(['message'=>'Deleted']);
    }
}
