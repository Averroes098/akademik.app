<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = ['nim', 'nama_lengkap', 'jurusan', 'angkatan', 'email', 'no_telepon'];

    public function penghargaans()
    {
        return $this->hasMany(Penghargaan::class);
    }

    public function jadwals()
    {
        return $this->hasMany(Jadwal::class);
    }

    public function kelulusans()
    {
        return $this->hasMany(Kelulusan::class);
    }

    public function nilaiProtefls()
    {
        return $this->hasMany(NilaiProtefl::class);
    }
}