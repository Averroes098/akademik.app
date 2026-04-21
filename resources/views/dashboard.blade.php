@extends('layouts.app')

@section('title', 'Dashboard SIAKAD')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Dashboard Akademik</h1>

    <!-- 1. Tabel Informasi Mahasiswa -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">📋 Informasi Mahasiswa</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>NIM</th><th>Nama</th><th>Jurusan</th><th>Angkatan</th><th>Email</th></tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $mhs)
                    <tr>
                        <td>{{ $mhs->nim }}</td>
                        <td>{{ $mhs->nama_lengkap }}</td>
                        <td>{{ $mhs->jurusan }}</td>
                        <td>{{ $mhs->angkatan }}</td>
                        <td>{{ $mhs->email }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 2. Tabel Penghargaan Ekstrakurikuler (PEM) -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">🏆 Penghargaan Ekstrakurikuler (PEM)</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Mahasiswa</th><th>Penghargaan</th><th>Tingkat</th><th>Tahun</th><th>Penyelenggara</th></tr>
                </thead>
                <tbody>
                    @forelse($penghargaans as $ph)
                    <tr>
                        <td>{{ $ph->mahasiswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $ph->nama_penghargaan }}</td>
                        <td>{{ $ph->tingkat }}</td>
                        <td>{{ $ph->tahun_diperoleh }}</td>
                        <td>{{ $ph->penyelenggara }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 3. Tabel Jadwal Hari Ini -->
    <div class="card mb-4">
        <div class="card-header bg-info text-white">📅 Jadwal Hari Ini</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Mata Kuliah</th><th>Jam</th><th>Ruangan</th><th>Dosen</th><th>Mahasiswa</th></tr>
                </thead>
                <tbody>
                    @forelse($jadwalHariIni as $jadwal)
                    <tr>
                        <td>{{ $jadwal->matakuliah->nama_mk ?? '-' }}</td>
                        <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                        <td>{{ $jadwal->ruangan }}</td>
                        <td>{{ $jadwal->dosen_pengampu }}</td>
                        <td>{{ $jadwal->mahasiswa->nama_lengkap ?? '-' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5">Tidak ada jadwal hari ini</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 4. Tabel Mata Kuliah -->
    <div class="card mb-4">
        <div class="card-header bg-warning">📚 Mata Kuliah</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Kode MK</th><th>Nama MK</th><th>SKS</th><th>Semester</th><th>Jurusan</th></tr>
                </thead>
                <tbody>
                    @forelse($matakuliahs as $mk)
                    <tr>
                        <td>{{ $mk->kode_mk }}</td>
                        <td>{{ $mk->nama_mk }}</td>
                        <td>{{ $mk->sks }}</td>
                        <td>{{ $mk->semester }}</td>
                        <td>{{ $mk->jurusan }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 5. Tabel Kelulusan ICT Mahasiswa UNY -->
    <div class="card mb-4">
        <div class="card-header bg-danger text-white">💻 Kelulusan ICT Mahasiswa UNY</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Mahasiswa</th><th>Sertifikasi</th><th>Tahun Lulus</th><th>Skor</th><th>Tingkat</th></tr>
                </thead>
                <tbody>
                    @forelse($kelulusans as $kl)
                    <tr>
                        <td>{{ $kl->mahasiswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $kl->sertifikasi }}</td>
                        <td>{{ $kl->tahun_lulus }}</td>
                        <td>{{ $kl->skor }}</td>
                        <td>{{ $kl->tingkat }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- 6. Tabel Hasil Nilai ProTEFL -->
    <div class="card mb-4">
        <div class="card-header bg-dark text-white">📝 Hasil Nilai ProTEFL</div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr><th>Mahasiswa</th><th>Mata Kuliah</th><th>Tugas</th><th>UTS</th><th>UAS</th><th>Nilai Akhir</th><th>Grade</th></tr>
                </thead>
                <tbody>
                    @forelse($nilaiProtefls as $nilai)
                    <tr>
                        <td>{{ $nilai->mahasiswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $nilai->matakuliah->nama_mk ?? '-' }}</td>
                        <td>{{ $nilai->nilai_tugas }}</td>
                        <td>{{ $nilai->nilai_uts }}</td>
                        <td>{{ $nilai->nilai_uas }}</td>
                        <td>{{ $nilai->nilai_akhir }}</td>
                        <td>{{ $nilai->grade }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7">Tidak ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection