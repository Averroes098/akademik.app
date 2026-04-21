<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penghargaan extends Model
{
    protected $fillable = ['mahasiswa_id', 'nama_penghargaan', 'tingkat', 'tahun_diperoleh', 'penyelenggara', 'deskripsi'];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }
}