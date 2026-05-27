<?php

namespace Database\Seeders;

use App\Models\Schedule;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run()
    {
        $schedules = [
            // Pemrograman Web (subject_id: 1)
            [
                'subject_id'  => 1,
                'hari'        => 'Senin',
                'jam_mulai'   => '08:00:00',
                'jam_selesai' => '10:30:00',
                'ruangan'     => 'Lab Komputer 1',
            ],
            // Database (subject_id: 2)
            [
                'subject_id'  => 2,
                'hari'        => 'Selasa',
                'jam_mulai'   => '10:00:00',
                'jam_selesai' => '12:30:00',
                'ruangan'     => 'Lab Komputer 2',
            ],
            // Algoritma (subject_id: 3)
            [
                'subject_id'  => 3,
                'hari'        => 'Rabu',
                'jam_mulai'   => '13:00:00',
                'jam_selesai' => '14:40:00',
                'ruangan'     => 'Ruang A101',
            ],
            // Jaringan Komputer (subject_id: 4)
            [
                'subject_id'  => 4,
                'hari'        => 'Kamis',
                'jam_mulai'   => '08:00:00',
                'jam_selesai' => '10:30:00',
                'ruangan'     => 'Lab Jaringan',
            ],
            // Sistem Operasi (subject_id: 5)
            [
                'subject_id'  => 5,
                'hari'        => 'Jumat',
                'jam_mulai'   => '09:00:00',
                'jam_selesai' => '10:40:00',
                'ruangan'     => 'Ruang B202',
            ],
        ];

        foreach ($schedules as $schedule) {
            Schedule::create($schedule);
        }
    }
}