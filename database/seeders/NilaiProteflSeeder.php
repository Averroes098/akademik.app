<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\NilaiProtefl;

class NilaiProteflSeeder extends Seeder
{
    public function run(): void
    {
        // Nilai untuk mahasiswa Nafi (id=1) pada mata kuliah Pemrograman Web (id=1)
        NilaiProtefl::create([
            'mahasiswa_id' => 1,
            'matakuliah_id' => 1,
            'nilai_tugas' => 90.0,
            'nilai_uts' => 85.0,
            'nilai_uas' => 88.0,
            'nilai_akhir' => 87.5,
            'grade' => 'A',
        ]);

        // Nilai untuk mahasiswa Nafi pada mata kuliah Basis Data (id=2)
        NilaiProtefl::create([
            'mahasiswa_id' => 1,
            'matakuliah_id' => 2,
            'nilai_tugas' => 85.0,
            'nilai_uts' => 80.0,
            'nilai_uas' => 82.0,
            'nilai_akhir' => 82.0,
            'grade' => 'B+',
        ]);
    }
}