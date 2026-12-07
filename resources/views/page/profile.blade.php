@extends('layouts.app')

@section('title', 'Profile Toko - ' . $toko['nama'])

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white text-center py-4">
                <div class="d-flex justify-content-center mb-3">
                    <img src="{{ asset('img/' . ($toko['logo'] ?? 'logo_darmastore.jpeg')) }}"
                        alt="Logo {{ $toko['nama'] }}"
                        class="rounded-circle"
                        style="width: 120px; height: 120px; object-fit: cover;">
                </div>
                <h3 class="mb-1 fw-bold text-dark">{{ $toko['nama'] }}</h3>
                <p class="text-muted small mb-2">{{ $toko['tagline'] }}</p>
                <span class="badge bg-success px-3 py-2">{{ $toko['status'] }}</span>
            </div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Nama Toko</span>
                    <span class="fw-semibold text-dark">{{ $toko['nama'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Pemilik / Founder</span>
                    <span>{{ $toko['owner'] }} (NIM: {{ $toko['nim'] }})</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Kategori Usaha</span>
                    <span>{{ $toko['kategori'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Lokasi Toko</span>
                    <span>{{ $toko['lokasi'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Email Resmi</span>
                    <span>{{ $toko['email'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Kontak WhatsApp</span>
                    <span>{{ $toko['telepon'] }}</span>
                </li>
                <li class="list-group-item d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-muted">Jam Operasional</span>
                    <span>{{ $toko['jam_operasional'] }}</span>
                </li>
            </ul>
        </div>
    </div>
</div>
@endsection
