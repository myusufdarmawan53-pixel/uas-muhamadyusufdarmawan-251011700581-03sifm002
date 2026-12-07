<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;

class MahasiswaController extends Controller
{
    // Menampilkan halaman profil toko Darma Store dari tabel profil_perusahaan
    public function index()
    {
        $profil = ProfilPerusahaan::first();

        // Fallback data jika tabel profil_perusahaan belum terisi
        $toko = [
            'nama' => $profil->nama_toko ?? 'Darma Store',
            'tagline' => $profil->slogan ?? 'Toko Pakaian & Fashion Modern Berkualitas',
            'owner' => $profil->pemilik ?? 'Muhamad Yusuf Darmawan',
            'nim' => $profil->nim ?? '251011700581',
            'kategori' => $profil->kategori_usaha ?? 'E-Commerce Busana & Fashion',
            'lokasi' => $profil->alamat ?? 'Pamulang, Tangerang Selatan',
            'email' => $profil->email ?? 'darma.store@example.com',
            'telepon' => $profil->telepon ?? '+62 812-3456-7890',
            'jam_operasional' => $profil->jam_operasional ?? 'Senin - Sabtu (08.00 - 21.00 WIB)',
            'logo' => $profil->logo ?? 'logo_darmastore.jpeg',
            'status' => 'Official Store Terverifikasi',
        ];

        return view('page.profile', compact('toko'));
    }
}
