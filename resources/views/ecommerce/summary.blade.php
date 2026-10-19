@extends('layouts.app')

@section('title', 'Ringkasan Produk - Belanja Yuk!')

@section('content')
<div class="container my-5">
    {{-- Tombol Navigasi Kembali ke Home --}}
    <div class="mb-4">
        <a href="{{ route('ecommerce.index') }}" class="btn btn-outline-secondary btn-sm">
            &larr; Kembali ke Katalog Utama
        </a>
    </div>

    {{-- Header Halaman Ringkasan --}}
    <div class="mb-4 text-center">
        <h2 class="fw-bold text-dark">Ringkasan Data Produk</h2>
        <p class="text-muted">Tabel ringkasan seluruh koleksi busana yang tersedia di <strong>Darma Store</strong></p>
    </div>

    {{-- Kartu Ringkasan Statistik --}}
    <div class="row g-3 mb-4 justify-content-center">
        <div class="col-md-4 col-sm-6">
            <div class="card shadow-sm border-0 text-center py-3">
                <h6 class="text-muted small text-uppercase mb-1">Total Produk Ditemukan</h6>
                <h3 class="fw-bold text-primary mb-0" id="totalProductCount">{{ $products->count() }} Pakaian</h3>
            </div>
        </div>
    </div>

    {{-- Filter Kategori --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-funnel-fill text-primary fs-5"></i>
                <label for="categoryFilter" class="fw-bold text-dark mb-0">Filter Kategori:</label>
            </div>
            <div class="col-md-4 col-12">
                <select id="categoryFilter" class="form-select border-primary shadow-sm">
                    <option value="all">-- Semua Kategori --</option>
                    {{-- Mengambil daftar kategori unik dari data produk --}}
                    @foreach ($products->pluck('category')->unique() as $category)
                        <option value="{{ Str::slug($category) }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    {{-- Tabel Data Produk Pakaian --}}
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0 text-dark">Tabel Produk Pakaian</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle mb-0" id="productTable">
                    <thead class="table-primary">
                        <tr>
                            <th class="text-center" style="width: 50px;">No</th>
                            <th class="text-center" style="width: 100px;">Foto</th>
                            <th>Nama Pakaian</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Deskripsi Singkat</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $index => $item)
                            <tr class="product-row" data-category="{{ Str::slug($item->category) }}">
                                <td class="text-center fw-bold row-number">{{ $index + 1 }}</td>
                                <td class="text-center">
                                    <img src="{{ asset('assets/images/' . $item->image) }}" 
                                         alt="{{ $item->name }}" 
                                         class="rounded" 
                                         style="width: 60px; height: 60px; object-fit: cover;">
                                </td>
                                <td class="fw-semibold text-dark">{{ $item->name }}</td>
                                <td>
                                    <span class="badge bg-secondary">{{ $item->category }}</span>
                                </td>
                                <td class="text-danger fw-bold text-nowrap">
                                    Rp {{ number_format($item->price, 0, ',', '.') }}
                                </td>
                                <td class="text-muted small">
                                    {{ Str::limit($item->description, 70) }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('ecommerce.show', $item->id) }}" class="btn btn-primary btn-sm">
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyRow">
                                <td colspan="7" class="text-center py-4 text-muted">
                                    Belum ada data produk pakaian yang tersedia.
                                </td>
                            </tr>
                        @endforelse
                        
                        {{-- Baris khusus jika hasil filter tidak ditemukan --}}
                        <tr id="noMatchRow" style="display: none;">
                            <td colspan="7" class="text-center py-4 text-muted fs-6">
                                Tidak ada produk pakaian untuk kategori yang dipilih.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Script JS untuk logika Filter --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const categoryFilter = document.getElementById('categoryFilter');
        const rows = document.querySelectorAll('.product-row');
        const totalCountEl = document.getElementById('totalProductCount');
        const noMatchRow = document.getElementById('noMatchRow');

        categoryFilter.addEventListener('change', function () {
            const selectedCategory = this.value;
            let visibleCount = 0;

            rows.forEach(row => {
                const rowCategory = row.getAttribute('data-category');

                if (selectedCategory === 'all' || rowCategory === selectedCategory) {
                    row.style.display = '';
                    visibleCount++;
                    // Update penomoran tabel agar tetap urut (1, 2, 3...)
                    row.querySelector('.row-number').textContent = visibleCount;
                } else {
                    row.style.display = 'none';
                }
            });

            // Tampilkan pesan kosong jika tidak ada produk yang cocok
            if (visibleCount === 0) {
                noMatchRow.style.display = '';
            } else {
                noMatchRow.style.display = 'none';
            }

            // Update statistik total produk sesuai filter
            totalCountEl.textContent = visibleCount + ' Pakaian';
        });
    });
</script>
@endsection