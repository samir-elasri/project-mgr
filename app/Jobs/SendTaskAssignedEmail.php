<?php

namespace App\Jobs;

use App\Models\Task;
use App\Notifications\TaskAssignedNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendTaskAssignedEmail implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public int $taskId) {}

    public function handle(): void
    {
        $task = Task::with('assignee','project')->find($this->taskId);
        if ($task && $task->assignee) {
            $task->assignee->notify(new TaskAssignedNotification($task));
        }
    }
}
