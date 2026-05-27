<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            ProductSeeder::class,
            MahasiswaSeeder::class,
            MajorSeeder::class,
            SubjectSeeder::class,
            StudentSeeder::class,
            ScheduleSeeder::class,
        ]);
    }
}