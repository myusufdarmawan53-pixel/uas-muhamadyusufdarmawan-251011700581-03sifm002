<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Membuat tabel profil_perusahaan untuk mengelola data Profil Toko Darma Store.
     */
    public function up(): void
    {
        Schema::create('profil_perusahaan', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko');
            $table->string('slogan');
            $table->string('pemilik');
            $table->string('nim');
            $table->string('kategori_usaha');
            $table->string('alamat');
            $table->string('email');
            $table->string('telepon');
            $table->string('jam_operasional');
            $table->text('tentang');
            $table->string('logo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Menghapus tabel profil_perusahaan saat rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil_perusahaan');
    }
};
