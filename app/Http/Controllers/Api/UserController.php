<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Menampilkan halaman Kelola User di panel Admin.
     */
    public function index()
    {
        return view('admin.users.index');
    }

    /**
     * Mengambil seluruh data user dalam format JSON (dipakai DataTables AJAX & Postman).
     */
    public function getData()
    {
        try {
            $users = User::all();

            return response()->json([
                'success' => true,
                'message' => 'Data user berhasil diambil.',
                'data' => $users,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data user.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Menyimpan user baru lewat API (Postman / AJAX).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
            'role' => 'nullable|string|max:50',
        ]);

        // Password wajib disimpan dalam bentuk Hash
        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = $validated['role'] ?? 'user';

        $user = User::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dibuat.',
            'data' => $user,
        ], 201);
    }

    /**
     * Menampilkan detail 1 user berdasarkan ID.
     */
    public function show(string $id)
    {
        try {
            $user = User::findOrFail($id);

            return response()->json([
                'success' => true,
                'message' => 'Data user berhasil diambil.',
                'data' => $user,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data user tidak ditemukan.',
                'error' => $e->getMessage(),
            ], 404);
        }
    }

    /**
     * Memperbarui data user lewat API (Postman / AJAX).
     */
    public function update(Request $request, string $id)
    {
        try {
            $user = User::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'email' => 'sometimes|required|string|email|max:255|unique:users,email,'.$user->id,
                'password' => 'nullable|string|min:6',
                'phone' => 'nullable|string|max:30',
                'address' => 'nullable|string|max:255',
                'role' => 'nullable|string|max:50',
            ]);

            if (! empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'User berhasil diperbarui.',
                'data' => $user,
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data user tidak ditemukan.',
            ], 404);
        }
    }

    /**
     * Menghapus user berdasarkan ID lewat API (Postman / AJAX).
     */
    public function destroy(string $id)
    {
        try {
            $user = User::findOrFail($id);
            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'User berhasil dihapus.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Data user tidak ditemukan.',
                'error' => $e->getMessage(),
            ], 404);
        }
    }
}
