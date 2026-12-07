<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilPerusahaan extends Model
{
    // Menentukan nama tabel bahasa Indonesia
    protected $table = 'profil_perusahaan';

    // Kolom pada tabel profil_perusahaan untuk informasi profil toko
    protected $fillable = [
        'nama_toko',
        'slogan',
        'pemilik',
        'nim',
        'kategori_usaha',
        'alamat',
        'email',
        'telepon',
        'jam_operasional',
        'tentang',
        'logo',
    ];
}
