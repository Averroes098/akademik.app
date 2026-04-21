<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,        // buat akun login
            MahasiswaSeeder::class,
            MatakuliahSeeder::class,
            PenghargaanSeeder::class,
            JadwalSeeder::class,
            KelulusanSeeder::class,
            NilaiProteflSeeder::class,
        ]);
    }
}