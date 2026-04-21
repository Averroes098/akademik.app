<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiProtefl extends Model
{
    protected $fillable = ['mahasiswa_id', 'matakuliah_id', 'nilai_tugas', 'nilai_uts', 'nilai_uas', 'nilai_akhir', 'grade'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function matakuliah()
    {
        return $this->belongsTo(Matakuliah::class);
    }
}