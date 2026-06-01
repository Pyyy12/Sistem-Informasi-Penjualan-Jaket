<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jaket extends Model
{
    protected $fillable = [
        'kode_jaket',
        'nama_jaket',
        'kategori',
        'ukuran',
        'warna',
        'stok',
        'harga',
        'deskripsi',
        'gambar',
    ];
}