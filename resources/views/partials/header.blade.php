{{-- Navbar Minimalis Modern (Inspirasi E-Commerce Scandinavian / ECOSHOP) --}}
<nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
        {{-- Logo & Brand Toko --}}
        <a class="navbar-brand navbar-brand-custom d-flex align-items-center gap-1" href="{{ url('/') }}">
            DARMA<span>STORE</span>
        </a>

        {{-- Tombol Mobile Menu --}}
        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDarma">
            <i class="bi bi-list fs-2 text-dark"></i>
        </button>

        {{-- Menu Navigasi Tengah & Kanan --}}
        <div class="collapse navbar-collapse" id="navbarDarma">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link nav-link-custom {{ Request::is('/') ? 'active' : '' }}">
                        Home
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/ringkasan') }}" class="nav-link nav-link-custom {{ Request::is('ringkasan*') ? 'active' : '' }}">
                        Ringkasan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/profile') }}" class="nav-link nav-link-custom {{ Request::is('profile*') ? 'active' : '' }}">
                        Profile
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link nav-link-custom {{ Request::is('about*') ? 'active' : '' }}">
                        About
                    </a>
                </li>
            </ul>

            {{-- Ikon Cepat Kanan (User & Info UTS) --}}
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3 py-1 fw-bold" style="font-size: 0.78rem;" data-bs-toggle="modal" data-bs-target="#modalIdentitas">
                    <i class="bi bi-person-badge me-1"></i> NIM: 251011700581
                </button>
            </div>
        </div>
    </div>
</nav>
