<?php

use App\Http\Controllers\Api\EcommerceApiController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

// Endpoint Autentikasi API untuk pengujian via Postman
Route::post('/login', [LoginController::class, 'loginApi']);
Route::post('/register', [LoginController::class, 'register']);

// Endpoint yang dilindungi oleh Bearer Token Sanctum
Route::middleware('auth:sanctum')->group(function () {
    // CRUD User API (dipakai oleh DataTables AJAX di Admin & Postman)
    Route::apiResource('users', UserController::class);
    Route::get('/list-users', [UserController::class, 'getData'])->name('list-users');

    // CRUD Produk Baju API (untuk pengujian Postman)
    Route::apiResource('products', EcommerceApiController::class);

    // Logout API (menghapus token yang aktif)
    Route::post('/logout', [LoginController::class, 'logoutApi']);
});
