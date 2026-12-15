<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmploymentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'type_name' => 'Permanent',
                'description' => 'Personnel holding permanent government appointments.',
            ],
            [
                'type_name' => 'Casual',
                'description' => 'Personnel employed under casual government appointments.',
            ],
            [
                'type_name' => 'Contract of Service (COS)',
                'description' => 'Personnel engaged under a Contract of Service.',
            ],
            [
                'type_name' => 'Job Order (JO)',
                'description' => 'Personnel engaged under a Job Order arrangement.',
            ],
        ];

        foreach ($types as $type) {
            DB::table('employment_types')->updateOrInsert(
                ['type_name' => $type['type_name']],
                [
                    'description' => $type['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
