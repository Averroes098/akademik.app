<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Matakuliah;

class MatakuliahSeeder extends Seeder
{
    public function run(): void
    {
        Matakuliah::create([
            'kode_mk' => 'TI123',
            'nama_mk' => 'Pemrograman Web',
            'sks' => 3,
            'semester' => '3',
            'jurusan' => 'Teknologi Informasi',
        ]);

        Matakuliah::create([
            'kode_mk' => 'TI124',
            'nama_mk' => 'Basis Data',
            'sks' => 3,
            'semester' => '3',
            'jurusan' => 'Teknologi Informasi',
        ]);

        Matakuliah::create([
            'kode_mk' => 'TI125',
            'nama_mk' => 'Jaringan Komputer',
            'sks' => 3,
            'semester' => '3',
            'jurusan' => 'Teknologi Informasi',
        ]);
    }
}