<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            EmploymentTypeSeeder::class,
            EmploymentStatusSeeder::class,

            TaskPrioritySeeder::class,
            TaskStatusSeeder::class,
            TaskAssignmentStatusSeeder::class,
            
            EventTypeSeeder::class,
            EventStatusSeeder::class,
        ]);
    }
}
