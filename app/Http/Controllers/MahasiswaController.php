<?php

namespace App\Http\Controllers;

class MahasiswaController extends Controller
{
    // Menampilkan halaman profil toko Darma Store
    public function index()
    {
        $toko = [
            'nama' => 'Darma Store',
            'tagline' => 'Toko Pakaian & Fashion Modern Berkualitas',
            'owner' => 'Muhamad Yusuf Darmawan',
            'nim' => '251011700581',
            'kategori' => 'E-Commerce Busana & Fashion',
            'lokasi' => 'Pamulang, Tangerang Selatan',
            'email' => 'darma.store@example.com',
            'telepon' => '+62 812-3456-7890',
            'jam_operasional' => 'Senin - Sabtu (08.00 - 21.00 WIB)',
            'status' => 'Official Store Terverifikasi',
        ];

        return view('page.profile', compact('toko'));
    }
}
