@extends('layouts.app')

@section('title', 'About - Darma Store')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm border-0 p-4 mb-4">
            <h2 class="fw-bold text-dark mb-3">Tentang Darma Store</h2>
            <p class="text-secondary lh-base">
                <strong>Darma Store</strong> adalah platform e-commerce busana modern yang berkomitmen menghadirkan aneka pilihan pakaian berkualitas tinggi, mulai dari kaos kasual, kemeja rapi, outerwear hangat, hingga dress dan pakaian formal modern dengan harga yang terjangkau.
            </p>
            <p class="text-secondary lh-base">
                Kami percaya bahwa setiap orang berhak tampil percaya diri dengan pakaian yang nyaman, modis, dan tahan lama. Setiap produk yang kami sediakan telah melewati kurasi kualitas bahan yang cermat agar nyaman digunakan untuk aktivitas sehari-hari maupun acara khusus.
            </p>

            <hr class="my-4">

            <h5 class="fw-bold text-dark mb-3">Nilai Utama Kami</h5>
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <h6 class="fw-bold text-primary mb-1">100% Produk Pilihan</h6>
                        <small class="text-muted">Material kain katun premium dan jahitan yang rapi.</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <h6 class="fw-bold text-primary mb-1">Harga Bersahabat</h6>
                        <small class="text-muted">Koleksi busana trendi dengan penawaran harga terbaik.</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-3 bg-light rounded text-center h-100">
                        <h6 class="fw-bold text-primary mb-1">Pengiriman Cepat</h6>
                        <small class="text-muted">Proses pesanan yang sigap dan aman sampai tujuan.</small>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="small text-muted">
                <strong>Catatan Akademik:</strong> Aplikasi e-commerce Darma Store ini dikembangkan oleh <strong>Muhamad Yusuf Darmawan</strong> (NIM: <strong>251011700581</strong>) sebagai pemenuhan Ujian Tengah Semester (UTS) mata kuliah Pemrograman Web pada Program Studi Sistem Informasi, Universitas Pamulang.
            </div>
        </div>
    </div>
</div>
@endsection
