@extends('admin.template')

@section('title', 'Edit Produk Baju')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Produk Baju</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name" class="form-label fw-semibold">Nama Produk Baju</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="category" class="form-label fw-semibold">Kategori</label>
                    <input type="text" class="form-control" id="category" name="category" value="{{ old('category', $product->category) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label fw-semibold">Harga (Rp)</label>
                    <input type="number" class="form-control" id="price" name="price" value="{{ old('price', (int) $product->price) }}" required min="0">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="image" class="form-label fw-semibold">Gambar Produk</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    @if ($product->image)
                        <div class="mt-2">
                            <img src="{{ asset('assets/images/' . $product->image) }}" alt="Preview" class="img-thumbnail" style="max-height: 120px; object-fit: cover;">
                            <small class="text-muted d-block mt-1">Gambar saat ini: {{ $product->image }} (kosongkan jika tidak ingin mengubah)</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-12 mb-3">
                    <label for="description" class="form-label fw-semibold">Deskripsi</label>
                    <textarea class="form-control" id="description" name="description" rows="4" required>{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Ubah</button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
