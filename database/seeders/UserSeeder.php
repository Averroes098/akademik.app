<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
{
    Mahasiswa::firstOrCreate(
        ['nim' => '23051130044'],
        [
            'nama_lengkap' => 'Muhammad Nafi Averroes',
            'jurusan' => 'Teknologi Informasi',
            'angkatan' => 2023,
            'email' => 'nafi@student.uny.ac.id',
            'no_telepon' => '081234567890',
        ]
    );
}
}