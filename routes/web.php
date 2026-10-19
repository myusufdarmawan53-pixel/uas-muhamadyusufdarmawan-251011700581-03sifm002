<?php

use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

// Halaman utama (katalog daftar baju Darma Store)
Route::get('/', [EcommerceController::class, 'index'])->name('ecommerce.index');

// Halaman detail produk baju berdasarkan ID (contoh: /ecommerce/1)
Route::get('/ecommerce/{id}', [EcommerceController::class, 'show'])->name('ecommerce.show');

// Halaman ringkasan tabel data produk baju (page terpisah)
Route::get('/ringkasan', [EcommerceController::class, 'summary'])->name('ecommerce.summary');

// Halaman profil toko Darma Store
Route::get('/profile', [MahasiswaController::class, 'index'])->name('profile');

// Halaman tentang toko Darma Store
Route::get('/about', function () {
    return view('page.about');
})->name('about');
