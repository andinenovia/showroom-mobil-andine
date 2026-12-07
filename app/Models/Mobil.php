<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    protected $table = 'mobils';

    protected $fillable = [
        'nama_mobil',
        'merk',
        'tahun',
        'harga',
        'warna',
        'transmisi',
        'bahan_bakar',
        'kilometer',
        'status',
        'gambar',
    ];
}
