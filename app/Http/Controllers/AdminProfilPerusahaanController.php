<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use Illuminate\Http\Request;

class AdminProfilPerusahaanController extends Controller
{
    /**
     * Menampilkan halaman kelola Profil Perusahaan / Toko Darma Store.
     */
    public function index()
    {
        $profil = ProfilPerusahaan::first();

        return view('admin.profil_perusahaan.index', compact('profil'));
    }

    /**
     * Memperbarui data Profil Perusahaan (Darma Store) beserta upload logo jika ada.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'slogan' => 'required|string|max:255',
            'pemilik' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'kategori_usaha' => 'required|string|max:150',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'telepon' => 'required|string|max:50',
            'jam_operasional' => 'required|string|max:150',
            'tentang' => 'required|string',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $profil = ProfilPerusahaan::first();
        $namaLogo = $profil ? $profil->logo : null;

        if ($request->hasFile('logo')) {
            if ($namaLogo && file_exists(public_path('img/'.$namaLogo)) && $namaLogo !== 'logo_darmastore.jpeg') {
                unlink(public_path('img/'.$namaLogo));
            }
            $namaLogo = time().'_'.$request->file('logo')->getClientOriginalName();
            $request->file('logo')->move(public_path('img'), $namaLogo);
        }

        $data = [
            'nama_toko' => $request->nama_toko,
            'slogan' => $request->slogan,
            'pemilik' => $request->pemilik,
            'nim' => $request->nim,
            'kategori_usaha' => $request->kategori_usaha,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'jam_operasional' => $request->jam_operasional,
            'tentang' => $request->tentang,
            'logo' => $namaLogo,
        ];

        if ($profil) {
            $profil->update($data);
        } else {
            ProfilPerusahaan::create($data);
        }

        return redirect()->route('admin.profil-perusahaan.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }
}
