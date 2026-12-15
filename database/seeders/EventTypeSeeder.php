<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'type_name' => 'Meeting',
                'description' => 'Internal or official meetings.',
            ],
            [
                'type_name' => 'Training',
                'description' => 'Employee training activities.',
            ],
            [
                'type_name' => 'Seminar',
                'description' => 'Seminars and learning sessions.',
            ],
            [
                'type_name' => 'Conference',
                'description' => 'Conferences and official gatherings.',
            ],
            [
                'type_name' => 'Official Business',
                'description' => 'Official work-related activities.',
            ],
            [
                'type_name' => 'Other',
                'description' => 'Other scheduled activities.',
            ],
        ];

        foreach ($types as $type) {
            DB::table('event_types')->updateOrInsert(
                ['type_name' => $type['type_name']],
                [
                    'description' => $type['description'],
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
