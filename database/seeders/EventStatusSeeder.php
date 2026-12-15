<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EventStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            [
                'status_name' => 'Pending',
                'description' => 'Event is awaiting approval.',
            ],
            [
                'status_name' => 'Approved',
                'description' => 'Event has been approved.',
            ],
            [
                'status_name' => 'Rejected',
                'description' => 'Event request has been rejected.',
            ],
            [
                'status_name' => 'Cancelled',
                'description' => 'Event has been cancelled.',
            ],
            [
                'status_name' => 'Completed',
                'description' => 'Event has been completed.',
            ],
        ];

        foreach ($statuses as $status) {
            DB::table('event_statuses')->updateOrInsert(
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
