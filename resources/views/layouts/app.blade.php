<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Darma Store - Toko Fashion & Busana Modern')</title>

    {{-- Memanggil CSS Bootstrap dari folder public/Bootstrap sesuai ketentuan nomor 5 --}}
    <link rel="stylesheet" href="{{ asset('Bootstrap/css/bootstrap.min.css') }}">

    {{-- Bootstrap Icons CDN untuk ikon modern shopping, user, search, dll --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Google Fonts: Plus Jakarta Sans & Montserrat untuk tipografi modern seperti referensi --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --ds-yellow: #f5be18;
            --ds-yellow-hover: #e0ac0f;
            --ds-dark: #121212;
            --ds-light-bg: #f8f9fa;
            --ds-gray: #6c757d;
            --ds-card-bg: #f5f5f5;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #ffffff;
            color: #1a1a1a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        h1, h2, h3, h4, .brand-font, .hero-title, .section-title {
            font-family: 'Montserrat', sans-serif;
            letter-spacing: -0.5px;
        }

        /* Navbar Minimalis Modern */
        .navbar-custom {
            background-color: #ffffff;
            border-bottom: 1px solid #f0f0f0;
            padding-top: 1rem;
            padding-bottom: 1rem;
            transition: all 0.3s ease;
        }
        .navbar-brand-custom {
            font-size: 1.4rem;
            font-weight: 900;
            letter-spacing: 1.5px;
            color: #111111 !important;
            text-transform: uppercase;
        }
        .navbar-brand-custom span {
            color: var(--ds-yellow);
        }
        .nav-link-custom {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #444444 !important;
            padding: 0.5rem 1rem !important;
            transition: color 0.2s ease;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            color: #000000 !important;
            border-bottom: 2px solid var(--ds-yellow);
        }

        /* Hero Banner Modern Kuning (Sesuai Referensi Gambar) */
        .hero-showcase {
            background-color: var(--ds-yellow);
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            padding: 4rem 3rem;
            margin-bottom: 3.5rem;
        }
        .hero-badge-tag {
            font-size: 0.8rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #111111;
            opacity: 0.85;
        }
        .hero-price {
            font-size: 1.8rem;
            font-weight: 900;
            color: #111111;
        }
        .hero-title {
            font-size: 3.4rem;
            font-weight: 900;
            line-height: 1.05;
            text-transform: uppercase;
            color: #111111;
        }
        .btn-hero-dark {
            background-color: #111111;
            color: #ffffff;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 0.85rem 2rem;
            border-radius: 8px;
            border: 2px solid #111111;
            transition: all 0.2s ease;
        }
        .btn-hero-dark:hover {
            background-color: transparent;
            color: #111111;
        }
        .hero-image-container {
            position: relative;
            text-align: center;
        }
        .hero-image {
            max-height: 440px;
            width: auto;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        /* Grid Produk Minimalis (Sesuai Tile Desain Referensi) */
        .section-header {
            margin-bottom: 2.5rem;
        }
        .section-header h2 {
            font-weight: 900;
            font-size: 2rem;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #111111;
        }
        .section-header p {
            font-size: 0.9rem;
            color: #777777;
            max-width: 550px;
            margin: 0.5rem auto 0;
        }

        .product-tile {
            background-color: #ffffff;
            border: 1px solid #ebebeb;
            border-radius: 14px;
            overflow: hidden;
            transition: all 0.25s ease-in-out;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .product-tile:hover {
            transform: translateY(-5px);
            box-shadow: 0 14px 28px rgba(0, 0, 0, 0.08);
            border-color: #d1d5db;
        }
        .product-tile-img {
            background-color: #f7f7f7;
            position: relative;
            padding-top: 100%; /* 1:1 Square */
            overflow: hidden;
        }
        .product-tile-img img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }
        .product-tile:hover .product-tile-img img {
            transform: scale(1.06);
        }
        .tile-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            background-color: rgba(255, 255, 255, 0.95);
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 4px 10px;
            border-radius: 4px;
            color: #111111;
        }
        .product-tile-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }
        .product-tile-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #111111;
            margin-bottom: 0.4rem;
            line-height: 1.35;
        }
        .product-tile-desc {
            font-size: 0.8rem;
            color: #777777;
            line-height: 1.45;
            margin-bottom: 0.85rem;
            flex-grow: 1;
        }
        .product-tile-price {
            font-weight: 800;
            font-size: 1.05rem;
            color: #111111;
        }

        /* Accent Highlight Tile (Mirip Tile Kuning di Referensi) */
        .product-tile-accent {
            background-color: var(--ds-yellow);
            border-color: var(--ds-yellow);
        }
        .product-tile-accent .product-tile-title {
            color: #111111;
        }
        .product-tile-accent .product-tile-desc {
            color: #333333;
        }

        /* Tombol Aksi */
        .btn-ds-primary {
            background-color: #111111;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-radius: 6px;
            padding: 0.5rem 1.1rem;
            border: 1px solid #111111;
            transition: all 0.2s ease;
        }
        .btn-ds-primary:hover {
            background-color: var(--ds-yellow);
            color: #111111;
            border-color: var(--ds-yellow);
        }

        /* Footer */
        .footer-custom {
            background-color: #111111;
            color: #888888;
            padding-top: 3.5rem;
            padding-bottom: 2rem;
            margin-top: auto;
            border-top: 1px solid #222222;
        }
        .footer-brand {
            font-weight: 900;
            font-size: 1.3rem;
            letter-spacing: 1.5px;
            color: #ffffff;
            text-transform: uppercase;
        }
        .footer-brand span {
            color: var(--ds-yellow);
        }
        .footer-links a {
            color: #aaaaaa;
            text-decoration: none;
            font-size: 0.85rem;
            transition: color 0.2s ease;
        }
        .footer-links a:hover {
            color: var(--ds-yellow);
        }
    </style>
    @yield('styles')
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Memanggil template navigasi header dari folder partials --}}
    <header>
        @include('partials.header')
    </header>

    {{-- Konten halaman utama --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Modal Identitas Mahasiswa UTS --}}
    <div class="modal fade" id="modalIdentitas" tabindex="-1" aria-labelledby="modalIdentitasLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow" style="border-radius: 16px;">
                <div class="modal-header bg-dark text-white border-0" style="border-radius: 16px 16px 0 0;">
                    <h5 class="modal-title fw-bold" id="modalIdentitasLabel">
                        <i class="bi bi-info-circle-fill text-warning me-2"></i> Identitas Mahasiswa UTS
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <table class="table table-bordered mb-0">
                        <tbody>
                            <tr>
                                <th class="bg-light" style="width: 38%;">Nama Mahasiswa</th>
                                <td class="fw-bold">Muhamad Yusuf Darmawan</td>
                            </tr>
                            <tr>
                                <th class="bg-light">NIM</th>
                                <td>251011700581 <span class="badge bg-warning text-dark fw-bold ms-1">Digit Terakhir: 1</span></td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Toko</th>
                                <td class="fw-bold text-primary">Darma Store</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tema UTS</th>
                                <td>E-commerce Baju</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Tabel Database</th>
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
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-dark rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    {{-- Memanggil template footer dari folder partials --}}
    @include('partials.footer')

    {{-- Memanggil Javascript Bootstrap Bundle dari folder public/Bootstrap --}}
    <script src="{{ asset('Bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    @yield('scripts')
</body>
</html>
