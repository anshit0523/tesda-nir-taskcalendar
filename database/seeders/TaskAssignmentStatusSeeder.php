<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskAssignmentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'status_name' => 'Pending',
                'description' => 'Employee has not started the assigned task.',
            ],
            [
                'status_name' => 'In Progress',
                'description' => 'Employee is currently working on the task.',
            ],
            [
                'status_name' => 'Completed',
                'description' => 'Employee has completed the assigned task.',
            ],
        ];

        foreach ($statuses as $status) {
            DB::table('task_assignment_statuses')->updateOrInsert(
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
