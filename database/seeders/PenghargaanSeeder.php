<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Penghargaan;

class PenghargaanSeeder extends Seeder
{
    public function run(): void
    {
        // Asumsikan mahasiswa dengan id=1 adalah Nafi (23051130044)
        Penghargaan::create([
            'mahasiswa_id' => 1,
            'nama_penghargaan' => 'Juara 1 Lomba Web Development',
            'tingkat' => 'Nasional',
            'tahun_diperoleh' => 2024,
            'penyelenggara' => 'Kemendikbud',
            'deskripsi' => 'Membuat aplikasi chatbot AI',
        ]);

        Penghargaan::create([
            'mahasiswa_id' => 2,
            'nama_penghargaan' => 'Mahasiswa Berprestasi',
            'tingkat' => 'Universitas',
            'tahun_diperoleh' => 2024,
            'penyelenggara' => 'UNY',
            'deskripsi' => 'IPK tertinggi di angkatan',
        ]);
    }
}