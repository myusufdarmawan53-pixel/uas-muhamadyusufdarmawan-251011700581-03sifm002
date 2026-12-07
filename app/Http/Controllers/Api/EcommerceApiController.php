<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ecommerce;
use Illuminate\Http\Request;

class EcommerceApiController extends Controller
{
    /**
     * Mengambil daftar seluruh produk baju dalam format JSON untuk Postman.
     */
    public function index()
    {
        $products = Ecommerce::latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar produk baju berhasil diambil.',
            'data' => $products,
        ]);
    }

    /**
     * Menyimpan produk baju baru melalui API Postman.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // batasin ukuran file gambar maksimal 2MB
        ]);

        $imageName = 'baju_kaos_oversize.jpg';
        if ($request->hasFile('image')) {
            $imageName = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('assets/images'), $imageName);
        }

        $product = Ecommerce::create([
            'name' => $validated['name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'description' => $validated['description'],
            'image' => $imageName,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Produk baju berhasil ditambahkan.',
            'data' => $product,
        ], 201);
    }

    /**
     * Mengambil detail 1 produk baju berdasarkan ID.
     */
    public function show(string $id)
    {
        $product = Ecommerce::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk baju tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail produk baju berhasil diambil.',
            'data' => $product,
        ]);
    }

    /**
     * Memperbarui data produk baju melalui API Postman.
     */
    public function update(Request $request, string $id)
    {
        $product = Ecommerce::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk baju tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'category' => 'sometimes|required|string|max:100',
            'price' => 'sometimes|required|numeric|min:0',
            'description' => 'sometimes|required|string',
        ]);

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Produk baju berhasil diperbarui.',
            'data' => $product,
        ]);
    }

    /**
     * Menghapus produk baju melalui API Postman.
     */
    public function destroy(string $id)
    {
        $product = Ecommerce::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk baju tidak ditemukan.',
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produk baju berhasil dihapus.',
        ]);
    }
}
