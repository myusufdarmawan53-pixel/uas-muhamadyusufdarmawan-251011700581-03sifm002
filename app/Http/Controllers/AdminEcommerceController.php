<?php

namespace App\Http\Controllers;

use App\Models\Ecommerce;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminEcommerceController extends Controller
{
    /**
     * Menampilkan semua data produk baju pada halaman Admin.
     */
    public function index()
    {
        $products = Ecommerce::latest()->get();

        return view('admin.products.index', compact('products'));
    }

    /**
     * Menampilkan form tambah produk baju baru.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Menyimpan produk baju baru ke tabel ecommerce beserta upload gambar.
     */
    public function store(Request $request)
    {
        // Validasi input form produk
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Upload file gambar ke folder public/assets/images/
        $imageName = null;
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/images'), $imageName);
        }

        Ecommerce::create([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk baju berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit produk baju.
     */
    public function edit(string $id)
    {
        $product = Ecommerce::findOrFail($id);

        return view('admin.products.edit', compact('product'));
    }

    /**
     * Memperbarui data produk baju dan mengganti gambar jika diupload gambar baru.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $product = Ecommerce::findOrFail($id);
        $imageName = $product->image;

        if ($request->hasFile('image')) {
            // Hapus file gambar lama jika ada di folder public/assets/images/
            if ($product->image && file_exists(public_path('assets/images/'.$product->image))) {
                unlink(public_path('assets/images/'.$product->image));
            }
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/images'), $imageName);
        }

        $product->update([
            'name' => $request->name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imageName,
        ]);

        return redirect()->route('admin.products.index')->with('success', 'Produk baju berhasil diperbarui.');
    }

    /**
     * Menghapus produk baju beserta file gambarnya.
     */
    public function destroy(string $id)
    {
        $product = Ecommerce::findOrFail($id);

        if ($product->image && file_exists(public_path('assets/images/'.$product->image))) {
            unlink(public_path('assets/images/'.$product->image));
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk baju berhasil dihapus.');
    }

    /**
     * Export laporan seluruh data produk baju ke dalam file PDF menggunakan DomPDF.
     */
    public function exportPdf()
    {
        $products = Ecommerce::all();

        $pdf = Pdf::loadView('admin.products.pdf', compact('products'))
            ->setPaper('a4', 'landscape')
            ->setOption([
                'chroot' => public_path(),
                'isRemoteEnabled' => false,
            ]);

        return $pdf->download('laporan-produk-darma-store.pdf');
    }
}
