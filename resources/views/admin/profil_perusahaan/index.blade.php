@extends('admin.template')

@section('title', 'Kelola Profil Perusahaan')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Halaman Kelola Profil Perusahaan (Darma Store)</h5>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profil-perusahaan.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_toko" class="form-label fw-semibold">Nama Toko / Perusahaan</label>
                    <input type="text" class="form-control" id="nama_toko" name="nama_toko" value="{{ old('nama_toko', $profil->nama_toko ?? 'Darma Store') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="slogan" class="form-label fw-semibold">Slogan / Tagline</label>
                    <input type="text" class="form-control" id="slogan" name="slogan" value="{{ old('slogan', $profil->slogan ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="pemilik" class="form-label fw-semibold">Nama Pemilik / Founder</label>
                    <input type="text" class="form-control" id="pemilik" name="pemilik" value="{{ old('pemilik', $profil->pemilik ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="nim" class="form-label fw-semibold">NIM</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim', $profil->nim ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori_usaha" class="form-label fw-semibold">Kategori Usaha</label>
                    <input type="text" class="form-control" id="kategori_usaha" name="kategori_usaha" value="{{ old('kategori_usaha', $profil->kategori_usaha ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="alamat" class="form-label fw-semibold">Alamat / Lokasi</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat', $profil->alamat ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label fw-semibold">Email Resmi</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $profil->email ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="telepon" class="form-label fw-semibold">Telepon / WhatsApp</label>
                    <input type="text" class="form-control" id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="jam_operasional" class="form-label fw-semibold">Jam Operasional</label>
                    <input type="text" class="form-control" id="jam_operasional" name="jam_operasional" value="{{ old('jam_operasional', $profil->jam_operasional ?? '') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="logo" class="form-label fw-semibold">Logo Toko (Opsional)</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    @if (!empty($profil->logo))
                        <div class="mt-2">
                            <img src="{{ asset('img/' . $profil->logo) }}" alt="Logo" class="img-thumbnail" style="max-height: 90px; object-fit: cover;">
                            <small class="text-muted d-block mt-1">Logo saat ini: {{ $profil->logo }}</small>
                        </div>
                    @endif
                </div>
                <div class="col-md-12 mb-3">
                    <label for="tentang" class="form-label fw-semibold">Deskripsi Tentang Toko</label>
                    <textarea class="form-control" id="tentang" name="tentang" rows="4" required>{{ old('tentang', $profil->tentang ?? '') }}</textarea>
                </div>
                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
