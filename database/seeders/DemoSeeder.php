<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User,Project,Task,Comment};

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $admins   = User::factory()->count(3)->admin()->create();
        $managers = User::factory()->count(3)->manager()->create();
        $users    = User::factory()->count(5)->create();

        $projects = Project::factory()->count(5)->create([
            'created_by' => $admins->first()->id
        ]);

        $allUsers = $managers->merge($users);
        $tasks = collect();
        foreach ($projects as $p) {
            $tasks = $tasks->merge(
                Task::factory()->count(2)->create([
                    'project_id' => $p->id,
                    'assigned_to' => $allUsers->random()->id
                ])
            );
        }

        foreach ($tasks->take(10) as $t) {
            Comment::factory()->create([
                'task_id' => $t->id,
                'user_id' => $allUsers->random()->id
            ]);
        }
    }
}
