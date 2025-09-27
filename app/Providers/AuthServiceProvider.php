<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\{User,Task};

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        Gate::define('admin', fn(User $u) => $u->isAdmin());
        Gate::define('manager', fn(User $u) => $u->isManager() || $u->isAdmin());

        Gate::define('task-update', function(User $u, Task $task) {
            return $u->isManager() || $u->isAdmin() || $task->assigned_to === $u->id;
        });
    }
}
