<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel artikel untuk mengelola data Artikel/Berita toko.
     */
    public function up(): void
    {
        Schema::create('artikel', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori');
            $table->text('isi');
            $table->string('gambar')->nullable();
            $table->string('penulis');
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel artikel saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('artikel');
    }
};
