<?php

use App\Http\Controllers\AdminArtikelController;
use App\Http\Controllers\AdminEcommerceController;
use App\Http\Controllers\AdminGaleriController;
use App\Http\Controllers\AdminProfilPerusahaanController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\EcommerceController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MahasiswaController;
use App\Models\Artikel;
use App\Models\Ecommerce;
use App\Models\Galeri;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// ========================================================
// 1. AUTENTIKASI MANUAL (LOGIN & LOGOUT BERBASIS SESSION)
// ========================================================
Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::post('/actionlogin', [LoginController::class, 'login'])->name('login.action');
Route::post('/login', [LoginController::class, 'login']);
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout', [LoginController::class, 'logout']);

// ========================================================
// 2. HALAMAN PUBLIK / FRONTEND DARMA STORE
// ========================================================
Route::get('/', [EcommerceController::class, 'index'])->name('ecommerce.index');
Route::get('/ecommerce/{id}', [EcommerceController::class, 'show'])->name('ecommerce.show');
Route::get('/ringkasan', [EcommerceController::class, 'summary'])->name('ecommerce.summary');
Route::get('/artikel', [EcommerceController::class, 'articles'])->name('articles.index');
Route::get('/artikel/{id}', [EcommerceController::class, 'articleDetail'])->name('articles.show');
Route::get('/galeri', [EcommerceController::class, 'galleries'])->name('galleries.index');
Route::get('/profile', [MahasiswaController::class, 'index'])->name('profile');
Route::get('/about', [EcommerceController::class, 'about'])->name('about');

// ========================================================
// 3. HALAMAN ADMIN (DILINDUNGI MIDDLEWARE 'auth')
// ========================================================
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // Dashboard Admin: menampilkan ringkasan jumlah data & menu pengelolaan sistem
    Route::get('/', function () {
        $totalProduk = Ecommerce::count();
        $totalArtikel = Artikel::count();
        $totalGaleri = Galeri::count();
        $totalUsers = User::count();

        return view('admin.home', compact('totalProduk', 'totalArtikel', 'totalGaleri', 'totalUsers'));
    })->name('home');

    // Kelola User (AJAX DataTables + Toastr + API Token)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Export PDF Produk Baju (DomPDF) & CRUD Produk Baju
    Route::get('/products/pdf', [AdminEcommerceController::class, 'exportPdf'])->name('products.pdf');
    Route::resource('products', AdminEcommerceController::class)->except(['show']);

    // Export PDF Artikel & CRUD Artikel / Berita (tabel: artikel)
    Route::get('/artikel/pdf', [AdminArtikelController::class, 'exportPdf'])->name('artikel.pdf');
    Route::resource('artikel', AdminArtikelController::class)->except(['show']);

    // CRUD Galeri Foto (tabel: galeri)
    Route::resource('galeri', AdminGaleriController::class)->except(['show']);

    // Kelola Profil Perusahaan / Toko Darma Store (tabel: profil_perusahaan)
    Route::get('/profil-perusahaan', [AdminProfilPerusahaanController::class, 'index'])->name('profil-perusahaan.index');
    Route::put('/profil-perusahaan', [AdminProfilPerusahaanController::class, 'update'])->name('profil-perusahaan.update');
});
