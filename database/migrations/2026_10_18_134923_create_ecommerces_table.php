<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel 'ecommerce'.
     * Struktur kolom disesuaikan dengan ketentuan tema NIM 1 (E-commerce Baju).
     */
    public function up(): void
    {
        Schema::create('ecommerce', function (Blueprint $table) {
            $table->id();                    // Kolom id (Primary Key)
            $table->string('name');           // Kolom nama produk baju
            $table->text('description');      // Kolom deskripsi produk
            $table->decimal('price', 12, 2);  // Kolom harga produk
            $table->string('image');          // Kolom nama file gambar di folder public/assets/images/
            $table->string('category');       // Kolom kategori baju (misal: Kaos, Kemeja, Outerwear, dll)
            $table->timestamps();             // Kolom created_at & updated_at
        });
    }

    /**
     * Membatalkan migration (menghapus tabel jika dilakukan rollback).
     */
    public function down(): void
    {
        Schema::dropIfExists('ecommerce');
    }
};
