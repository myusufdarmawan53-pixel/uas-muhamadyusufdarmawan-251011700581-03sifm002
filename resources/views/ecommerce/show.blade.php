@extends('layouts.app')

@section('title', 'Detail Produk - ' . $product->name)

@section('content')

{{-- DIBUNGKUS CONTAINER AGAR TIDAK MEPET KE PINGGIR LAYAR --}}
<div class="container my-5">

    {{-- Tombol Navigasi Kembali ke Katalog --}}
    <div class="mb-4">
        <a href="{{ route('ecommerce.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Daftar Produk
        </a>
    </div>

    {{-- Kartu Detail Produk Pakaian --}}
    <div class="row justify-content-center g-4">

        {{-- Kolom Kiri: Foto Gambar Produk Pakaian --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                {{-- Mengambil file gambar dari folder public/assets/images/ --}}
                <img src="{{ asset('assets/images/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="img-fluid rounded"
                     style="width: 100%; max-height: 450px; object-fit: cover;">
            </div>
        </div>

        {{-- Kolom Kanan: Rincian Data Produk --}}
        <div class="col-md-6">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        {{-- Badge Kategori Produk --}}
                        <div class="mb-2">
                            <span class="badge bg-secondary">
                                {{ $product->category }}
                            </span>
                            <span class="badge bg-success">
                                Stok Tersedia
                            </span>
                        </div>

                        {{-- Nama Produk Pakaian --}}
                        <h2 class="card-title fw-bold text-dark mb-3">
                            {{ $product->name }}
                        </h2>

                        {{-- Harga Produk Format Rupiah --}}
                        <div class="mb-3">
                            <span class="text-muted small d-block">Harga Produk:</span>
                            <h3 class="text-danger fw-bold">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </h3>
                        </div>

                        <hr>

                        {{-- Deskripsi Produk Pakaian --}}
                        <div class="mb-3">
                            <h6 class="fw-bold text-dark mb-2">Deskripsi Produk:</h6>
                            <p class="card-text text-secondary lh-base">
                                {{ $product->description }}
                            </p>
                        </div>

                        {{-- Tabel Spesifikasi Produk (Komponen Bootstrap Table) --}}
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2">Spesifikasi Produk:</h6>
                            <table class="table table-bordered table-sm">
                                <tbody>
                                    <tr>
                                        <th class="bg-light" style="width: 35%;">Kategori</th>
                                        <td>{{ $product->category }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Harga</th>
                                        <td class="text-danger fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Kondisi</th>
                                        <td>Baru (100% Original)</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Ukuran Tersedia</th>
                                        <td>S, M, L, XL</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- Pilihan Ukuran Baju --}}
                        <div class="mb-4">
                            <h6 class="fw-bold text-dark mb-2">Pilihan Ukuran:</h6>
                            <div class="btn-group" role="group">
                                <input type="radio" class="btn-check" name="ukuran" id="sizeS" autocomplete="off" checked>
                                <label class="btn btn-outline-dark btn-sm" for="sizeS">S</label>

                                <input type="radio" class="btn-check" name="ukuran" id="sizeM" autocomplete="off">
                                <label class="btn btn-outline-dark btn-sm" for="sizeM">M</label>

                                <input type="radio" class="btn-check" name="ukuran" id="sizeL" autocomplete="off">
                                <label class="btn btn-outline-dark btn-sm" for="sizeL">L</label>

                                <input type="radio" class="btn-check" name="ukuran" id="sizeXL" autocomplete="off">
                                <label class="btn btn-outline-dark btn-sm" for="sizeXL">XL</label>
                            </div>
                        </div>
                    </div>

                    {{-- Tombol Aksi Pembelian --}}
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-primary" onclick="alert('Pesanan untuk baju {{ $product->name }} berhasil dibuat!')">
                            Beli Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

@endsection