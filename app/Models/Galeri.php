<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    // Menentukan nama tabel bahasa Indonesia
    protected $table = 'galeri';

    // Kolom pada tabel galeri untuk dokumentasi foto galeri toko
    protected $fillable = [
        'judul',
        'keterangan',
        'gambar',
    ];
}
