{{-- Navigasi Utama Frontend (mengikuti pola navbar belajar-laravel tanpa CDN) --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        {{-- Logo & Nama Toko --}}
        <a class="navbar-brand fw-bold" href="{{ url('/') }}">Darma Store</a>

        {{-- Tombol Menu Mobile --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Daftar Menu Navigasi --}}
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active fw-bold' : '' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/ringkasan') }}" class="nav-link {{ Request::is('ringkasan*') ? 'active fw-bold' : '' }}">Ringkasan</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/artikel') }}" class="nav-link {{ Request::is('artikel*') ? 'active fw-bold' : '' }}">Artikel</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/galeri') }}" class="nav-link {{ Request::is('galeri*') ? 'active fw-bold' : '' }}">Galeri</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/profile') }}" class="nav-link {{ Request::is('profile*') ? 'active fw-bold' : '' }}">Profile</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link {{ Request::is('about*') ? 'active fw-bold' : '' }}">About</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/admin') }}" class="nav-link {{ Request::is('admin*') ? 'active fw-bold' : '' }}">Admin</a>
                </li>
                @auth
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('logout') }}" class="btn btn-danger btn-sm fw-semibold">Logout</a>
                    </li>
                @else
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a href="{{ route('login') }}" class="btn btn-light btn-sm text-primary fw-semibold {{ Request::is('login*') ? 'active' : '' }}">Login</a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
