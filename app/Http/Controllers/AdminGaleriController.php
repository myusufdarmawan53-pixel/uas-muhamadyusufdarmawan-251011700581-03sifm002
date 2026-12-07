<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;

class AdminGaleriController extends Controller
{
    /**
     * Menampilkan daftar foto galeri pada halaman Admin.
     */
    public function index()
    {
        $daftarGaleri = Galeri::latest()->get();

        return view('admin.galeri.index', compact('daftarGaleri'));
    }

    /**
     * Menampilkan form tambah foto galeri baru.
     */
    public function create()
    {
        return view('admin.galeri.create');
    }

    /**
     * Menyimpan foto galeri baru ke tabel galeri beserta validasi upload gambar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'gambar' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $namaGambar = time().'_'.$request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('assets/images'), $namaGambar);
        }

        Galeri::create([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit foto galeri.
     */
    public function edit(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        return view('admin.galeri.edit', compact('galeri'));
    }

    /**
     * Memperbarui data galeri dan mengganti foto bila diupload foto baru.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'keterangan' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $galeri = Galeri::findOrFail($id);
        $namaGambar = $galeri->gambar;

        if ($request->hasFile('gambar')) {
            if ($galeri->gambar && file_exists(public_path('assets/images/'.$galeri->gambar))) {
                unlink(public_path('assets/images/'.$galeri->gambar));
            }
            $namaGambar = time().'_'.$request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('assets/images'), $namaGambar);
        }

        $galeri->update([
            'judul' => $request->judul,
            'keterangan' => $request->keterangan,
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil diperbarui.');
    }

    /**
     * Menghapus data foto galeri beserta file gambarnya.
     */
    public function destroy(string $id)
    {
        $galeri = Galeri::findOrFail($id);

        if ($galeri->gambar && file_exists(public_path('assets/images/'.$galeri->gambar))) {
            unlink(public_path('assets/images/'.$galeri->gambar));
        }

        $galeri->delete();

        return redirect()->route('admin.galeri.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
