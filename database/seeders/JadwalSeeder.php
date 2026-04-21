<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Jadwal;
use Carbon\Carbon;

class JadwalSeeder extends Seeder
{
    public function run(): void
    {
        // Hari ini (tanggal sekarang)
        $today = Carbon::today();

        Jadwal::create([
            'mahasiswa_id' => 1,
            'matakuliah_id' => 1, // Pemrograman Web
            'tanggal' => $today,
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:30:00',
            'ruangan' => 'Lab TI 1',
            'dosen_pengampu' => 'Yuniar Indrihapsari, S.T., M.Eng.',
        ]);

        Jadwal::create([
            'mahasiswa_id' => 1,
            'matakuliah_id' => 2, // Basis Data
            'tanggal' => $today,
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:30:00',
            'ruangan' => 'Lab TI 2',
            'dosen_pengampu' => 'Dr. Ir. Bambang',
        ]);
    }
}