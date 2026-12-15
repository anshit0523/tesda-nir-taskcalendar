<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskPrioritySeeder extends Seeder
{
    public function run(): void
    {
        $priorities = [
            [
                'priority_name' => 'Low',
                'description' => 'Tasks with low urgency.',
            ],
            [
                'priority_name' => 'Medium',
                'description' => 'Tasks with normal priority.',
            ],
            [
                'priority_name' => 'High',
                'description' => 'Tasks requiring prompt attention.',
            ],
            [
                'priority_name' => 'Urgent',
                'description' => 'Tasks requiring immediate attention.',
            ],
        ];

        foreach ($priorities as $priority) {
            DB::table('task_priorities')->updateOrInsert(
                ['priority_name' => $priority['priority_name']],
                [
                    'description' => $priority['description'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
