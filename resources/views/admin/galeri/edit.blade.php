@extends('admin.template')

@section('title', 'Edit Foto Galeri')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h4 class="fw-bold mb-4">Edit Foto Galeri</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="judul" class="form-label fw-semibold">Judul Foto</label>
                    <input type="text" class="form-control" id="judul" name="judul" value="{{ old('judul', $galeri->judul) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="gambar" class="form-label fw-semibold">File Foto</label>
                    <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                    @if ($galeri->gambar)
                        <div class="mt-2">
                            <img src="{{ asset('assets/images/' . $galeri->gambar) }}" alt="Preview" class="img-thumbnail" style="max-height: 120px; object-fit: cover;">
                            <small class="text-muted d-block mt-1">Gambar saat ini: {{ $galeri->gambar }} (kosongkan jika tidak ingin mengubah)</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-12 mb-3">
                    <label for="keterangan" class="form-label fw-semibold">Keterangan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" required>{{ old('keterangan', $galeri->keterangan) }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Ubah</button>
                    <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary px-4">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
