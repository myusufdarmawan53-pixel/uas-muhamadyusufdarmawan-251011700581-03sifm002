<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    // Menentukan nama tabel bahasa Indonesia sesuai ketentuan database
    protected $table = 'artikel';

    // Kolom pada tabel artikel yang dapat diisi secara massal
    protected $fillable = [
        'judul',
        'kategori',
        'isi',
        'gambar',
        'penulis',
    ];
}
