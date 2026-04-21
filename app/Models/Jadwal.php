<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $fillable = ['mahasiswa_id', 'matakuliah_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'ruangan', 'dosen_pengampu'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class);
    }
}