<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    /**
     * Menampilkan halaman login manual.
     * Jika sudah login (session aktif), langsung diarahkan ke dashboard admin.
     */
    public function index()
    {
        if (Auth::check()) {
            return redirect()->route('admin.home');
        }

        return view('login');
    }

    /**
     * Memproses login web secara manual menggunakan Session Laravel & Hash password.
     * Sekaligus membuat token Sanctum untuk kebutuhan AJAX DataTables di halaman admin.
     */
    public function login(Request $request)
    {
        // Validasi input form login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ];

        // Auth::attempt otomatis mengecek kecocokan password menggunakan Hash::check
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerasi session ID untuk mencegah session fixation
            $request->session()->regenerate();

            /** @var User $user */
            $user = Auth::user();
            $user->tokens()->where('name', 'web_admin_token')->delete();
            $token = $user->createToken('web_admin_token')->plainTextToken;
            $request->session()->put('api_token', $token);

            return redirect()->route('admin.home')->with('success', 'Login berhasil! Selamat datang, '.$user->name.'.');
        }

        return redirect()->route('login')
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password yang Anda masukkan salah.');
    }

    /**
     * Memproses logout dan menghapus session serta token aktif.
     */
    public function logout(Request $request)
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $user->tokens()->where('name', 'web_admin_token')->delete();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }

    /**
     * Endpoint API Register untuk pengujian melalui Postman.
     */
    public function register(Request $request)
    {
        $validatedData = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:255',
        ]);

        if ($validatedData->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data pendaftaran tidak valid.',
                'errors' => $validatedData->errors(),
            ], 422);
        }

        try {
            $user = User::create([
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                'phone' => $request->input('phone'),
                'address' => $request->input('address'),
                'role' => 'user',
            ]);

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'status' => true,
                'message' => 'User berhasil didaftarkan.',
                'user' => $user,
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal mendaftarkan user.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Endpoint API Login (Postman) untuk mendapatkan Bearer Token Sanctum.
     */
    public function loginApi(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Data login tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'success' => false,
                'message' => 'Email atau password salah.',
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login berhasil.',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'address' => $user->address,
                'role' => $user->role,
            ],
        ]);
    }

    /**
     * Endpoint API Logout (Postman) untuk menghapus token Sanctum yang sedang dipakai.
     */
    public function logoutApi(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => true,
            'message' => 'Logout berhasil.',
        ]);
    }
}
