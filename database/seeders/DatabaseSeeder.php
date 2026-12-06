<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Order matters: schedules need classes to exist first
        $this->call([
            UserSeeder::class,
            BakingClassSeeder::class,
            ScheduleSeeder::class,
        ]);
    }
}