<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'role_name' => 'Administrator',
                'description' => 'Manages system accounts, configurations, and overall system administration.',
            ],
            [
                'role_name' => 'Regional Director',
                'description' => 'Oversees regional operations and handles authorized approvals.',
            ],
            [
                'role_name' => 'HR',
                'description' => 'Manages personnel records, leave, attendance, timekeeping, and payroll.',
            ],
            [
                'role_name' => 'Regular Staff',
                'description' => 'Regular personnel who access assigned tasks and employee services.',
            ],
            [
                'role_name' => 'JO / Non-Regular Staff',
                'description' => 'Job Order and other non-regular personnel with permitted system access.',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['role_name' => $role['role_name']],
                [
                    'description' => $role['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
