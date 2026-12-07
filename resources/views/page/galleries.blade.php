@extends('layouts.app')

@section('title', 'Galeri - Darma Store')

@section('content')
<div class="my-4">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">Galeri Darma Store</h2>
        <p class="text-muted">Dokumentasi etalase, koleksi baju, dan lookbook resmi kami</p>
    </div>

    <div class="row g-4 justify-content-center">
        @forelse ($daftarGaleri as $galeri)
            <div class="col-md-4 col-sm-6">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset('assets/images/' . $galeri->gambar) }}"
                         alt="{{ $galeri->judul }}"
                         class="card-img-top"
                         style="height: 240px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold text-dark">{{ $galeri->judul }}</h5>
                        <p class="card-text text-muted small mb-0">{{ $galeri->keterangan }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada foto di galeri.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
