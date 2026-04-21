<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Penghargaan;
use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Kelulusan;
use App\Models\NilaiProtefl;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::latest()->take(5)->get();
        $penghargaans = Penghargaan::with('mahasiswa')->latest()->take(5)->get();
        $jadwalHariIni = Jadwal::with(['mahasiswa', 'matakuliah'])
            ->whereDate('tanggal', today())
            ->take(5)
            ->get();
        $matakuliahs = Matakuliah::latest()->take(5)->get();
        $kelulusans = Kelulusan::with('mahasiswa')->latest()->take(5)->get();
        $nilaiProtefls = NilaiProtefl::with(['mahasiswa', 'matakuliah'])->latest()->take(5)->get();

        return view('dashboard', compact(
            'mahasiswas', 'penghargaans', 'jadwalHariIni',
            'matakuliahs', 'kelulusans', 'nilaiProtefls'
        ));
    }
}