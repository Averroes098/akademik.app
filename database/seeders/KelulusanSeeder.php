<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelulusan;

class KelulusanSeeder extends Seeder
{
    public function run(): void
    {
        Kelulusan::create([
            'mahasiswa_id' => 1,
            'sertifikasi' => 'Certified Web Developer',
            'tahun_lulus' => 2024,
            'skor' => '850',
            'tingkat' => 'Advanced',
        ]);

        Kelulusan::create([
            'mahasiswa_id' => 2,
            'sertifikasi' => 'Network Associate',
            'tahun_lulus' => 2024,
            'skor' => '720',
            'tingkat' => 'Intermediate',
        ]);
    }
}