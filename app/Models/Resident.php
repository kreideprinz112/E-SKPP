<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Resident extends Model
{
    protected $table = 'residents';

    public $timestamps = false; // <-- INI YANG WAJIB LU TAMBAH

    protected $fillable = [
        'nip',
        'nama',
        'jabatan',
        'unit_kerja',
        'nomor_skpp',
        'tanggal_terbit',
        'kategori',
        'status',
    ];
}
