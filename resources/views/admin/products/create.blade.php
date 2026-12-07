@extends('admin.template')

@section('title', 'Tambah Produk Baju')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Tambah Produk Baju</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Produk Baju</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Kaos Polos Cotton Combed">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label fw-semibold">Kategori</label>
                    <input type="text" class="form-control" id="category" name="category" value="{{ old('category') }}" required placeholder="Contoh: Kaos & T-Shirt / Kemeja / Outerwear">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" required min="0" placeholder="Contoh: 125000">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label fw-semibold">Gambar Produk</label>
                    <input type="file" class="form-control" id="image" name="image" required accept="image/*">
                    <small class="text-muted">Format: jpg, jpeg, png, gif, webp (maksimal 2MB)</small>
                </div>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required placeholder="Masukkan deskripsi bahan, ukuran, dan keunggulan produk">{{ old('description') }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Simpan</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
