<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Ecommerce;
use App\Models\Galeri;
use App\Models\ProfilPerusahaan;

class EcommerceController extends Controller
{
    // Menampilkan semua data baju, profil toko, artikel terbaru, dan galeri di halaman utama
    public function index()
    {
        $products = Ecommerce::all();
        $profil = ProfilPerusahaan::first();
        $daftarArtikel = Artikel::latest()->take(3)->get();
        $daftarGaleri = Galeri::latest()->take(4)->get();

        return view('ecommerce.index', compact('products', 'profil', 'daftarArtikel', 'daftarGaleri'));
    }

    // Menampilkan detail satu produk baju berdasarkan ID
    public function show($id)
    {
        $product = Ecommerce::findOrFail($id);

        return view('ecommerce.show', compact('product'));
    }

    // Menampilkan halaman ringkasan data produk (tampilan tabel di page terpisah)
    public function summary()
    {
        $products = Ecommerce::all();

        return view('ecommerce.summary', compact('products'));
    }

    // Menampilkan daftar artikel/berita toko
    public function articles()
    {
        $daftarArtikel = Artikel::latest()->get();

        return view('page.articles', compact('daftarArtikel'));
    }

    // Menampilkan detail satu artikel/berita
    public function articleDetail($id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('page.article-detail', compact('artikel'));
    }

    // Menampilkan halaman galeri foto toko
    public function galleries()
    {
        $daftarGaleri = Galeri::latest()->get();

        return view('page.galleries', compact('daftarGaleri'));
    }

    // Menampilkan halaman tentang toko (About) dari tabel profil_perusahaan
    public function about()
    {
        $profil = ProfilPerusahaan::first();

        return view('page.about', compact('profil'));
    }
}
