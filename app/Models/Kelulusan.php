<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelulusan extends Model
{
    protected $fillable = ['mahasiswa_id', 'sertifikasi', 'tahun_lulus', 'skor', 'tingkat'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}