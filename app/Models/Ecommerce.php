<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ecommerce extends Model
{
    // Menentukan nama tabel database secara spesifik sesuai soal UTS (tabel: ecommerce)
    protected $table = 'ecommerce';

    // Mendaftarkan kolom-kolom yang boleh diisi datanya (Mass Assignment)
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'category',
    ];
}
