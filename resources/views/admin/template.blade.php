<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="api-token" content="{{ session('api_token') }}">
    <title>@yield('title', 'Admin Panel') - Darma Store</title>

    {{-- Semua CSS dan JS dipanggil secara LOKAL dari folder public/ (tanpa CDN) --}}
    <link rel="stylesheet" href="{{ asset('bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/datatables.min.css') }}">
    <link rel="stylesheet" href="{{ asset('DataTables/toastr.min.css') }}">

    <script src="{{ asset('DataTables/jquery-3.6.1.js') }}"></script>
    <script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('DataTables/datatables.min.js') }}"></script>
    <script src="{{ asset('DataTables/toastr.min.js') }}"></script>
    <script>
        // Token API Sanctum dari session untuk autentikasi AJAX DataTables & API
        const API_TOKEN = "{{ session('api_token') }}";
    </script>
</head>

<style>
    body {
        background-color: #f8f9fa;
    }

    .admin-sidebar {
        width: 250px;
        background-color: #343a40;
        color: #fff;
        min-height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 20px;
        z-index: 1000;
    }

    .admin-sidebar .nav-link {
        color: #fff;
        padding: 10px 20px;
    }

    .admin-sidebar .nav-link:hover,
    .admin-sidebar .nav-link.active {
        background-color: #495057;
        color: #fff;
        font-weight: 600;
    }

    .admin-content {
        margin-left: 250px;
        padding: 20px;
    }

    @media (max-width: 768px) {
        .admin-sidebar {
            width: 100%;
            position: relative;
            min-height: auto;
        }

        .admin-content {
            margin-left: 0;
        }
    }
</style>

<body>
    {{-- Sidebar Menu Admin --}}
    <div class="admin-sidebar shadow">
        <h4 class="text-center fw-bold text-white pb-3 border-bottom border-secondary">
            Admin Darma Store
        </h4>

        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin') ? 'active' : '' }}" href="{{ route('admin.home') }}">
                    Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/products*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                    Produk Baju
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/artikel*') ? 'active' : '' }}" href="{{ route('admin.artikel.index') }}">
                    Artikel / Berita
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/galeri*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
                    Galeri Foto
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/profil-perusahaan*') ? 'active' : '' }}" href="{{ route('admin.profil-perusahaan.index') }}">
                    Profil Perusahaan
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">
                    Kelola Users
                </a>
            </li>
            <li class="nav-item border-top border-secondary mt-2 pt-2">
                <a class="nav-link text-info" href="{{ route('ecommerce.index') }}" target="_blank">
                    Lihat Website
                </a>
            </li>
            <li>
                <div class="p-3 border-top border-secondary">
                    <a href="{{ route('logout') }}" class="btn btn-danger w-100">Logout</a>
                </div>
            </li>
        </ul>
    </div>

    {{-- Konten Utama Admin --}}
    <div class="admin-content">
        <div class="d-flex justify-content-between align-items-center p-3 mb-4 border-bottom bg-white rounded shadow-sm">
            <h4 class="mb-0 fw-bold text-dark">Admin Dashboard</h4>
            <span class="text-muted">Halo, <strong>{{ Auth::user()->name }}</strong>!</span>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    {{-- Konfigurasi Toastr otomatis untuk pesan flash & error validasi --}}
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
