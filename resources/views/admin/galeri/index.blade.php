@extends('admin.template')

@section('title', 'Kelola Galeri Foto')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0">Halaman Kelola Galeri Foto</h5>
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary">Tambah Foto Galeri</a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered w-100" id="tb_galeri">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Judul Foto</th>
                        <th>Keterangan</th>
                        <th style="width: 140px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarGaleri as $index => $galeri)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($galeri->gambar)
                                    <img src="{{ asset('assets/images/' . $galeri->gambar) }}" alt="{{ $galeri->judul }}" class="img-thumbnail" style="max-width: 100px; max-height: 100px; object-fit: cover;">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $galeri->judul }}</td>
                            <td>{{ $galeri->keterangan }}</td>
                            <td>
                                <a href="{{ route('admin.galeri.edit', $galeri->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.galeri.destroy', $galeri->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus foto galeri ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('#tb_galeri').DataTable();
    });
</script>
@endpush
