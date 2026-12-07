<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminArtikelController extends Controller
{
    /**
     * Menampilkan daftar artikel/berita pada halaman Admin.
     */
    public function index()
    {
        $daftarArtikel = Artikel::latest()->get();

        return view('admin.artikel.index', compact('daftarArtikel'));
    }

    /**
     * Menampilkan form tambah artikel/berita.
     */
    public function create()
    {
        return view('admin.artikel.create');
    }

    /**
     * Menyimpan artikel baru ke tabel artikel beserta validasi & upload gambar.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'isi' => 'required|string',
            'penulis' => 'nullable|string|max:150',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar')) {
            $namaGambar = time().'_'.$request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('assets/images'), $namaGambar);
        }

        Artikel::create([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi' => $request->isi,
            'penulis' => $request->penulis ?: (Auth::user()->name ?? 'Admin Darma Store'),
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit artikel.
     */
    public function edit(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        return view('admin.artikel.edit', compact('artikel'));
    }

    /**
     * Memperbarui artikel dan mengganti gambar jika ada file baru.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'kategori' => 'required|string|max:100',
            'isi' => 'required|string',
            'penulis' => 'nullable|string|max:150',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $artikel = Artikel::findOrFail($id);
        $namaGambar = $artikel->gambar;

        if ($request->hasFile('gambar')) {
            if ($artikel->gambar && file_exists(public_path('assets/images/'.$artikel->gambar))) {
                unlink(public_path('assets/images/'.$artikel->gambar));
            }
            $namaGambar = time().'_'.$request->file('gambar')->getClientOriginalName();
            $request->file('gambar')->move(public_path('assets/images'), $namaGambar);
        }

        $artikel->update([
            'judul' => $request->judul,
            'kategori' => $request->kategori,
            'isi' => $request->isi,
            'penulis' => $request->penulis ?: $artikel->penulis,
            'gambar' => $namaGambar,
        ]);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus artikel beserta gambarnya jika ada.
     */
    public function destroy(string $id)
    {
        $artikel = Artikel::findOrFail($id);

        if ($artikel->gambar && file_exists(public_path('assets/images/'.$artikel->gambar))) {
            unlink(public_path('assets/images/'.$artikel->gambar));
        }

        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Export laporan daftar artikel ke PDF menggunakan DomPDF.
     */
    public function exportPdf()
    {
        $daftarArtikel = Artikel::all();

        $pdf = Pdf::loadView('admin.artikel.pdf', compact('daftarArtikel'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => false,
            ]);

        return $pdf->download('laporan-artikel-darma-store.pdf');
    }
}
