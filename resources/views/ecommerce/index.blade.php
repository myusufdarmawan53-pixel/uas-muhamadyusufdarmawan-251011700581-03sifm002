@extends('layouts.app')

@section('title', 'Katalog Baju - Darma Store')

@section('content')

{{-- ========================================================
1. BANNER HERO / WELCOME (DENGAN DESKRIPSI TOKO)
   ======================================================== --}}
<div class="container my-4">
    <div class="card border-0 shadow-lg text-white overflow-hidden" 
         style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), 
                     url('{{ asset('img/Dorothea.jpeg') }}') center/cover no-repeat; 
                min-height: 400px; 
                border-radius: 12px;">
        
        <div class="card-body d-flex flex-column justify-content-center align-items-center h-100 text-center p-4 p-md-5">
            <span class="text-uppercase mb-2 px-3 py-1 rounded-pill bg-white bg-opacity-25 small fw-bold" style="letter-spacing: 2px; color: #fff;">
                Welcome To
            </span>
            <h1 class="fw-bold display-5 mb-1 text-white">Darma Store</h1>
            <p class="text-warning fw-semibold mb-2">Pusat Fashion & Penjualan Baju Terlengkap</p>
            
            {{-- Deskripsi Singkat Toko --}}
            <p class="text-light small mb-4" style="max-width: 550px;">
                Temukan berbagai koleksi pakaian berkualitas tinggi, trendi, dan nyaman untuk menunjang gaya fashion harianmu hanya di Darma Store.
            </p>
            
            {{-- Identitas Mahasiswa UTS --}}
            <div class="bg-dark bg-opacity-50 p-3 rounded-3 border border-light border-opacity-25 shadow-sm" style="max-width: 450px; width: 100%;">
                <div class="mb-1">
                    <span class="fw-bold text-white fs-5">251011700581</span>
                </div>
                <div class="text-white-50 small mb-1">
                    yusuf.darmawan@example.com
                </div>
                <div class="text-white-50 small mb-1">
                    Prodi Sistem Informasi &bull; Universitas Pamulang
                </div>
                <div class="fw-bold text-warning mt-2 pt-1 border-top border-secondary border-opacity-50">
                    MUHAMAD YUSUF DARMAWAN
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================================
     2. DAFTAR PRODUK (GRID CARD BOOTSTRAP DENGAN CONTAINER)
     ======================================================== --}}
<div class="container my-5">
    <div class="row g-4 justify-content-center">
        {{-- Perulangan data produk pakaian dari database --}}
        @forelse ($products as $product)
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    {{-- Menampilkan gambar produk dari folder public/assets/images/ --}}
                    <img src="{{ asset('assets/images/' . $product->image) }}" 
                         alt="{{ $product->name }}" 
                         class="card-img-top" 
                         style="height: 240px; object-fit: cover;">

                    <div class="card-body d-flex flex-column">
                        {{-- Badge Kategori Baju --}}
                        <div>
                            <span class="badge bg-secondary mb-2">
                                {{ $product->category }}
                            </span>
                        </div>

                        {{-- Nama Produk Baju --}}
                        <h5 class="card-title fw-bold text-dark">
                            {{ $product->name }}
                        </h5>

                        {{-- Potongan Deskripsi Singkat Produk --}}
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($product->description, 85) }}
                        </p>

                        {{-- Harga Format Rupiah --}}
                        <div class="mt-2 mb-3">
                            <span class="fw-bold text-danger fs-5">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Tombol Navigasi ke Halaman Detail Produk --}}
                        <a href="{{ route('ecommerce.show', $product->id) }}" class="btn btn-primary w-100">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Tidak ada data produk pakaian yang ditemukan.</p>
            </div>
        @endforelse
    </div>
</div>

{{-- ========================================================
     3. TAUTAN KE HALAMAN RINGKASAN PRODUK TERPISAH
     ======================================================== --}}
<div class="container mb-5">
    <div class="card border-0 shadow-sm text-center py-4 bg-white">
        <div class="card-body">
            <h5 class="fw-bold text-dark mb-2">Lihat Ringkasan Data Produk</h5>
            <p class="text-muted small mb-3">
                Tersedia tabel lengkap data seluruh produk busana pada halaman terpisah.
            </p>
            <a href="{{ route('ecommerce.summary') }}" class="btn btn-outline-primary btn-sm px-4">
                Buka Halaman Ringkasan Tabel &rarr;
            </a>
        </div>
    </div>
</div>

@endsection