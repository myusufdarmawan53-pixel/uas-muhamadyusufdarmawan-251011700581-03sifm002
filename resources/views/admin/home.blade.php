@extends('admin.template')

@section('title', 'Dashboard Admin')

@section('content')
{{-- Ringkasan Jumlah Data --}}
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm bg-primary text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Produk Baju</h6>
                <h2 class="fw-bold mb-0">{{ $totalProduk }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm bg-success text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Artikel / Berita</h6>
                <h2 class="fw-bold mb-0">{{ $totalArtikel }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm bg-warning text-dark h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Galeri Foto</h6>
                <h2 class="fw-bold mb-0">{{ $totalGaleri }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm bg-dark text-white h-100">
            <div class="card-body">
                <h6 class="text-uppercase small opacity-75">Total Users</h6>
                <h2 class="fw-bold mb-0">{{ $totalUsers }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- Menu Pengelolaan Sistem --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0">Menu Pengelolaan Sistem</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-4">
                <div class="p-3 border rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold">Kelola Produk Baju</h6>
                        <p class="text-muted small">Tambah, ubah, hapus produk baju, upload gambar, dan cetak laporan PDF.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.products.index') }}" class="btn btn-primary btn-sm">Buka Menu</a>
                        <a href="{{ route('admin.products.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Cetak PDF</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold">Kelola Artikel / Berita</h6>
                        <p class="text-muted small">Publikasi dan perbarui artikel tips fashion dan berita toko Darma Store.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.artikel.index') }}" class="btn btn-success btn-sm">Buka Menu</a>
                        <a href="{{ route('admin.artikel.pdf') }}" class="btn btn-danger btn-sm" target="_blank">Cetak PDF</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-3 border rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold">Kelola Galeri Foto</h6>
                        <p class="text-muted small">Unggah dan kelola foto etalase serta lookbook toko Darma Store.</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.galeri.index') }}" class="btn btn-warning btn-sm">Buka Menu</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 border rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold">Kelola Profil Perusahaan</h6>
                        <p class="text-muted small">Ubah nama toko, deskripsi tentang toko, alamat, kontak, dan logo resmi.</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.profil-perusahaan.index') }}" class="btn btn-info btn-sm text-white">Buka Menu</a>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 border rounded bg-light h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold">Kelola Users (API + DataTables)</h6>
                        <p class="text-muted small">Kelola akun administrator dan user menggunakan AJAX DataTables dan Toastr.</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-dark btn-sm">Buka Menu</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
