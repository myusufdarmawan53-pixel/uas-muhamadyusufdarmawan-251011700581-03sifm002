@extends('layouts.app')

@section('title', 'Katalog Baju - ' . ($profil->nama_toko ?? 'Darma Store'))

@section('content')

{{-- ========================================================
     1. BANNER HERO / WELCOME (DATA DINAMIS DARI PROFIL PERUSAHAAN)
     ======================================================== --}}
<div class="my-4">
    <div class="card border-0 shadow-lg text-white overflow-hidden"
         style="background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)),
                     url('{{ asset('img/Dorothea.jpeg') }}') center/cover no-repeat;
                min-height: 380px;
                border-radius: 12px;">

        <div class="card-body d-flex flex-column justify-content-center align-items-center text-center p-4 p-md-5">
            <span class="text-uppercase mb-2 px-3 py-1 rounded-pill bg-white bg-opacity-25 small fw-bold" style="letter-spacing: 2px;">
                Welcome To
            </span>
            <h1 class="fw-bold display-5 mb-1 text-white">{{ $profil->nama_toko ?? 'Darma Store' }}</h1>
            <p class="text-warning fw-semibold mb-2">{{ $profil->slogan ?? 'Pusat Fashion & Penjualan Baju Terlengkap' }}</p>

            {{-- Deskripsi Singkat Toko --}}
            <p class="text-light small mb-4" style="max-width: 580px;">
                {{ $profil->tentang ?? 'Temukan berbagai koleksi pakaian berkualitas tinggi, trendi, dan nyaman untuk menunjang gaya fashion harianmu hanya di Darma Store.' }}
            </p>

            {{-- Identitas Mahasiswa --}}
            <div class="bg-dark bg-opacity-50 p-3 rounded-3 border border-light border-opacity-25 shadow-sm" style="max-width: 450px; width: 100%;">
                <div class="mb-1">
                    <span class="fw-bold text-white fs-5">{{ $profil->nim ?? '251011700581' }}</span>
                </div>
                <div class="text-white-50 small mb-1">
                    {{ $profil->email ?? 'darma.store@example.com' }}
                </div>
                <div class="text-white-50 small mb-1">
                    Prodi Sistem Informasi &bull; Universitas Pamulang
                </div>
                <div class="fw-bold text-warning mt-2 pt-1 border-top border-secondary border-opacity-50">
                    {{ strtoupper($profil->pemilik ?? 'MUHAMAD YUSUF DARMAWAN') }}
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ========================================================
     2. DAFTAR PRODUK (GRID CARD BOOTSTRAP)
     ======================================================== --}}
<div class="my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Katalog Produk Baju</h3>
            <small class="text-muted">Koleksi pakaian pilihan terbaik dari Darma Store</small>
        </div>
        <a href="{{ route('ecommerce.summary') }}" class="btn btn-outline-primary btn-sm">
            Lihat Ringkasan Tabel &rarr;
        </a>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse ($products as $product)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('assets/images/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="card-img-top"
                         style="height: 240px; object-fit: cover;">

                    <div class="card-body d-flex flex-column">
                        <div>
                            <span class="badge bg-secondary mb-2">
                                {{ $product->category }}
                            </span>
                        </div>

                        <h5 class="card-title fw-bold text-dark">
                            {{ $product->name }}
                        </h5>

                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($product->description, 85) }}
                        </p>

                        <div class="mt-2 mb-3">
                            <span class="fw-bold text-danger fs-5">
                                Rp {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <a href="{{ route('ecommerce.show', $product->id) }}" class="btn btn-primary w-100 mt-auto">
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
     3. ARTIKEL & BERITA TERBARU
     ======================================================== --}}
@if (isset($daftarArtikel) && $daftarArtikel->isNotEmpty())
<div class="my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Artikel &amp; Berita Terbaru</h3>
            <small class="text-muted">Tips fashion dan kabar terkini dari Darma Store</small>
        </div>
        <a href="{{ route('articles.index') }}" class="btn btn-outline-primary btn-sm">
            Semua Artikel &rarr;
        </a>
    </div>

    <div class="row g-4">
        @foreach ($daftarArtikel as $artikel)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0">
                    @if ($artikel->gambar)
                        <img src="{{ asset('assets/images/' . $artikel->gambar) }}"
                             alt="{{ $artikel->judul }}"
                             class="card-img-top"
                             style="height: 180px; object-fit: cover;">
                    @endif
                    <div class="card-body d-flex flex-column">
                        <div>
                            <span class="badge bg-info text-dark mb-2">{{ $artikel->kategori }}</span>
                        </div>
                        <h6 class="card-title fw-bold text-dark">{{ $artikel->judul }}</h6>
                        <p class="card-text text-muted small flex-grow-1">
                            {{ Str::limit($artikel->isi, 90) }}
                        </p>
                        <a href="{{ route('articles.show', $artikel->id) }}" class="btn btn-outline-primary btn-sm mt-2">
                            Baca Selengkapnya
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

{{-- ========================================================
     4. GALERI TOKO
     ======================================================== --}}
@if (isset($daftarGaleri) && $daftarGaleri->isNotEmpty())
<div class="my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-0">Galeri Darma Store</h3>
            <small class="text-muted">Dokumentasi etalase &amp; lookbook koleksi baju</small>
        </div>
        <a href="{{ route('galleries.index') }}" class="btn btn-outline-primary btn-sm">
            Lihat Semua Galeri &rarr;
        </a>
    </div>

    <div class="row g-3">
        @foreach ($daftarGaleri as $galeri)
            <div class="col-md-3 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('assets/images/' . $galeri->gambar) }}"
                         alt="{{ $galeri->judul }}"
                         class="card-img-top"
                         style="height: 170px; object-fit: cover;">
                    <div class="card-body p-3">
                        <h6 class="fw-bold text-dark mb-1 small">{{ $galeri->judul }}</h6>
                        <small class="text-muted d-block">{{ Str::limit($galeri->keterangan, 55) }}</small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

@endsection