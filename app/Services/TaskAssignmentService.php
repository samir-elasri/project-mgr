<?php

namespace App\Services;

use App\Models\{Task, User};
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class TaskAssignmentService
{
    public function assign(Task $task, ?int $userId): Task
    {
        $data = ['assigned_to' => $userId];
        $validator = Validator::make($data, [
            'assigned_to' => ['nullable','exists:users,id'],
        ]);
        if ($validator->fails()) {
            throw new ValidationException($validator);
        }
        $task->assigned_to = $userId;
        $task->save();
        return $task->refresh();
    }
}
