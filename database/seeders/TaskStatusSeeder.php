<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'status_name' => 'Pending',
                'description' => 'Task has not started yet.',
            ],
            [
                'status_name' => 'In Progress',
                'description' => 'Task is currently being worked on.',
            ],
            [
                'status_name' => 'Completed',
                'description' => 'Task has been completed.',
            ],
            [
                'status_name' => 'Cancelled',
                'description' => 'Task has been cancelled.',
            ],
            [
                'status_name' => 'On Hold',
                'description' => 'Task is temporarily paused.',
            ],
        ];

        foreach ($statuses as $status) {
            DB::table('task_statuses')->updateOrInsert(
                ['status_name' => $status['status_name']],
                [
                    'description' => $status['description'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
