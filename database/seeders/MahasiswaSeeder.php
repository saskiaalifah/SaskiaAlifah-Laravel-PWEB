<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mahasiswas')->insert([
            [
                'nama' => 'Budi Santoso',
                'nim' => '2021001',
                'jurusan' => 'Teknik Informatika',
                'email' => 'budi@email.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama' => 'Siti Aminah',
                'nim' => '2021002',
                'jurusan' => 'Sistem Informasi',
                'email' => 'siti@email.com',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}