<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\BakingClass;
use App\Models\Schedule;

class ScheduleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
 public function run(): void
    {
        $classIds = BakingClass::pluck('id');

        // This month + next month, so the calendar always has data during the demo
        $start = now()->startOfMonth();
        $end = $start->copy()->addMonth()->endOfMonth();

        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            // Like HOW's November schedule: no classes on Tuesday and Thursday
            if ($date->isTuesday() || $date->isThursday()) {
                continue;
            }

            foreach (['morning', 'afternoon'] as $slot) {
                foreach (['A', 'B'] as $station) {
                    Schedule::create([
                        'baking_class_id' => $classIds->random(),
                        'class_date' => $date->toDateString(),
                        'slot' => $slot,
                        'station' => $station,
                        'capacity' => 10,
                    ]);
                }
            }
        }
    }
}
