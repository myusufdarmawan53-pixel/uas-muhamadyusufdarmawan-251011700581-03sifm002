<?php

namespace App\Http\Controllers;

use App\Models\Ecommerce;

class EcommerceController extends Controller
{
    // Menampilkan semua data baju ke halaman utama / katalog Darma Store
    public function index()
    {
        $products = Ecommerce::all();

        return view('ecommerce.index', compact('products'));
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
}
