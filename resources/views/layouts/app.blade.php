<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Darma Store - Sistem Penjualan Baju')</title>

    {{-- Memanggil CSS Bootstrap dan Toastr secara lokal (tanpa CDN) --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">
</head>
<body class="bg-light d-flex flex-column min-vh-100">

    {{-- Memanggil template navigasi header dari folder partials --}}
    <header>
        @include('partials.header')
    </header>

    {{-- Konten halaman utama (diisi oleh masing-masing view dengan @section('content')) --}}
    <main class="container flex-grow-1 mb-5">
        @yield('content')
    </main>

    {{-- Modal Identitas Mahasiswa --}}
    <div class="modal fade" id="modalIdentitas" tabindex="-1" aria-labelledby="modalIdentitasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalIdentitasLabel">Data Mahasiswa</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 35%;">Nama</th>
                                <td>Muhamad Yusuf Darmawan</td>
                            </tr>
                            <tr>
                                <th class="bg-light">NIM</th>
                                <td>251011700581 <span class="badge bg-success">(Digit Terakhir: 1)</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tema Proyek</th>
                                <td><strong>E-commerce Baju (Darma Store)</strong></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Tabel Utama</th>
                                <td><code>ecommerce</code></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Program Studi</th>
                                <td>Sistem Informasi</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kampus</th>
                                <td>Universitas Pamulang</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Memanggil template footer dari folder partials --}}
    @include('partials.footer')

    {{-- Memanggil jQuery, Bootstrap Bundle, dan Toastr JS secara lokal (tanpa CDN) --}}
    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>

    {{-- Menampilkan notifikasi Toastr otomatis dari session Laravel --}}
    <script>
        toastr.options = {
            closeButton: true,
            progressBar: true,
            positionClass: "toast-top-right",
            timeOut: "3500"
        };

        @if (session('success'))
            toastr.success("{{ session('success') }}");
        @endif

        @if (session('error'))
            toastr.error("{{ session('error') }}");
        @endif

        @if ($errors->any())
            @foreach ($errors->all() as $error)
                toastr.error("{{ $error }}");
            @endforeach
        @endif
    </script>
    @stack('scripts')
</body>
</html>
