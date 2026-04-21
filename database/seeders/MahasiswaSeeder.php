<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '23051130044',
            'nama_lengkap' => 'Muhammad Nafi Averroes',
            'jurusan' => 'Teknologi Informasi',
            'angkatan' => '2023',
            'email' => 'nafi@student.uny.ac.id',
            'no_telepon' => '081234567890',
        ]);

        // Tambah beberapa mahasiswa lain (opsional)
        Mahasiswa::create([
            'nim' => '23051130001',
            'nama_lengkap' => 'Budi Santoso',
            'jurusan' => 'Teknologi Informasi',
            'angkatan' => '2023',
            'email' => 'budi@student.uny.ac.id',
            'no_telepon' => '081234567891',
        ]);

        Mahasiswa::create([
            'nim' => '23051130002',
            'nama_lengkap' => 'Siti Aisyah',
            'jurusan' => 'Pendidikan Teknik Informatika',
            'angkatan' => '2023',
            'email' => 'siti@student.uny.ac.id',
            'no_telepon' => '081234567892',
        ]);

        Mahasiswa::updateOrCreate(
        ['nim' => '23051130044'], // Kunci unik untuk cek
        [
            'nama_lengkap' => 'Muhammad Nafi Averroes',
            'jurusan' => 'Teknologi Informasi',
            'angkatan' => '2023',
            'email' => 'nafi@student.uny.ac.id',
            'no_telepon' => '081234567890',
        ]

        );
    }
}