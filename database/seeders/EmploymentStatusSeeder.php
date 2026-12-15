<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmploymentStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'status_name' => 'Active',
                'description' => 'Currently employed personnel.',
            ],
            [
                'status_name' => 'Inactive',
                'description' => 'Personnel whose employment or account is inactive.',
            ],
            [
                'status_name' => 'Resigned',
                'description' => 'Personnel who have resigned.',
            ],
            [
                'status_name' => 'Retired',
                'description' => 'Personnel who have retired from government service.',
            ],
        ];

        foreach ($statuses as $status) {
            DB::table('employment_statuses')->updateOrInsert(
                ['status_name' => $status['status_name']],
                [
                    'description' => $status['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
