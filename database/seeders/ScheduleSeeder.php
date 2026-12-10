<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $studioId = DB::table('studios')
            ->where('name', 'VADIVA Studio')
            ->value('id');

        if (!$studioId) {
            return;
        }

        // Buat jadwal untuk 30 hari ke depan
        for ($i = 1; $i <= 30; $i++) {

            $date = Carbon::today()->addDays($i);

            // Lewati hari Minggu
            if ($date->isSunday()) {
                continue;
            }

            $slots = [
                ['09:00:00', '10:00:00'],
                ['11:00:00', '12:00:00'],
                ['13:00:00', '14:00:00'],
                ['15:00:00', '16:00:00'],
            ];

            foreach ($slots as $slot) {
                DB::table('schedules')->updateOrInsert(
                    [
                        'studio_id' => $studioId,
                        'booking_date' => $date->toDateString(),
                        'start_time' => $slot[0],
                    ],
                    [
                        'end_time' => $slot[1],
                        'status' => 'available',
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        }
    }
}
