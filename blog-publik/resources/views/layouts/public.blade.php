<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Blog') — Blog CMS</title>

    {{-- Bootstrap 5 CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ── Variabel warna — selaraskan dengan CMS admin (sidebar #2c3e50) ── */
        :root {
            --blog-primary:   #2c3e50;
            --blog-accent:    #3498db;
            --blog-light-bg:  #f4f6f9;
            --blog-card-border: #e2e8f0;
        }

        body {
            background: var(--blog-light-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* ── Navbar ── */
        .navbar-blog {
            background: var(--blog-primary);
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        .navbar-blog .navbar-brand {
            font-weight: 700;
            font-size: 1.3rem;
            color: #fff !important;
            letter-spacing: .5px;
        }
        .navbar-blog .nav-link {
            color: #bdc3c7 !important;
            font-size: .9rem;
        }
        .navbar-blog .nav-link:hover,
        .navbar-blog .nav-link.active {
            color: #fff !important;
        }

        /* ── Sidebar ── */
        .sidebar-widget {
            background: #fff;
            border-radius: 10px;
            border: 1px solid var(--blog-card-border);
            padding: 0;
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        .sidebar-widget-header {
            background: var(--blog-primary);
            color: #fff;
            padding: .75rem 1.2rem;
            font-weight: 600;
            font-size: .95rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }
        .sidebar-widget-body {
            padding: .75rem 0;
        }
        .kategori-link {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .5rem 1.2rem;
            color: #34495e;
            text-decoration: none;
            font-size: .9rem;
            transition: background .2s, color .2s;
            border-left: 3px solid transparent;
        }
        .kategori-link:hover,
        .kategori-link.active {
            background: #f0f4f8;
            color: var(--blog-accent);
            border-left-color: var(--blog-accent);
        }
        .kategori-badge {
            background: var(--blog-light-bg);
            color: #666;
            border-radius: 20px;
            padding: .15rem .55rem;
            font-size: .75rem;
            font-weight: 600;
        }

        /* ── Card Artikel ── */
        .artikel-card {
            background: #fff;
            border-radius: 10px;
            border: 1px solid var(--blog-card-border);
            overflow: hidden;
            transition: box-shadow .25s, transform .2s;
            height: 100%;
        }
        .artikel-card:hover {
            box-shadow: 0 6px 20px rgba(0,0,0,.1);
            transform: translateY(-3px);
        }
        .artikel-card-img {
            width: 100%;
            height: 190px;
            object-fit: cover;
        }
        .artikel-card-body {
            padding: 1rem 1.1rem 1.2rem;
        }
        .artikel-kategori-badge {
            font-size: .75rem;
            background: #e8f4fd;
            color: var(--blog-accent);
            border-radius: 20px;
            padding: .2rem .7rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: .5rem;
            text-decoration: none;
        }
        .artikel-kategori-badge:hover {
            background: var(--blog-accent);
            color: #fff;
        }
        .artikel-judul {
            font-size: 1rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: .4rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .artikel-meta {
            font-size: .78rem;
            color: #718096;
        }
        .artikel-meta i { margin-right: .25rem; }
        .artikel-ringkasan {
            font-size: .88rem;
            color: #4a5568;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-top: .5rem;
        }

        /* ── Section title ── */
        .section-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--blog-primary);
            border-left: 4px solid var(--blog-accent);
            padding-left: .75rem;
            margin-bottom: 1.25rem;
        }

        /* ── Footer ── */
        footer {
            background: var(--blog-primary);
            color: #bdc3c7;
            padding: 1.5rem 0;
            margin-top: 3rem;
            font-size: .85rem;
        }
        footer a { color: #3498db; text-decoration: none; }

        /* ── Tombol kembali ── */
        .btn-kembali {
            color: var(--blog-primary);
            border: 1px solid var(--blog-primary);
            border-radius: 6px;
            padding: .35rem .9rem;
            font-size: .88rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: background .2s, color .2s;
        }
        .btn-kembali:hover {
            background: var(--blog-primary);
            color: #fff;
        }

        /* ── Responsif ── */
        @media (max-width: 768px) {
            .artikel-card-img { height: 160px; }
        }
    </style>

    @stack('styles')
</head>
<body>

{{-- ═══════════════════════════════════════════════════════ NAVBAR ══ --}}
<nav class="navbar navbar-expand-lg navbar-blog mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">
            <i class="bi bi-journal-richtext me-2"></i>Blog CMS
        </a>
        <button class="navbar-toggler border-secondary" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarBlog">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarBlog">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link {{ Request::is('/') && !request('kategori') ? 'active' : '' }}"
                       href="{{ route('beranda') }}">
                        <i class="bi bi-house-door me-1"></i>Beranda
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

{{-- ═════════════════════════════════════════════════ KONTEN UTAMA ══ --}}
<div class="container">
    <div class="row">

        {{-- Konten Utama (kiri/tengah) --}}
        <div class="col-lg-8 col-md-7">
            @yield('konten')
        </div>

        {{-- Sidebar (kanan) --}}
        <div class="col-lg-4 col-md-5">

            {{-- Widget Kategori --}}
            <div class="sidebar-widget">
                <div class="sidebar-widget-header">
                    <i class="bi bi-tags-fill"></i> Kategori Artikel
                </div>
                <div class="sidebar-widget-body">

                    {{-- Link "Semua Artikel" --}}
                    <a href="{{ route('beranda') }}"
                       class="kategori-link {{ !isset($kategoriAktif) || !$kategoriAktif ? 'active' : '' }}">
                        <span><i class="bi bi-grid-3x3-gap me-1"></i>Semua Artikel</span>
                    </a>

                    {{-- Daftar kategori --}}
                    @forelse($semuaKategori as $kat)
                        <a href="{{ route('kategori.filter', $kat->id) }}"
                           class="kategori-link {{ isset($kategoriAktif) && $kategoriAktif && $kategoriAktif->id == $kat->id ? 'active' : '' }}">
                            <span><i class="bi bi-tag me-1"></i>{{ $kat->nama_kategori }}</span>
                            <span class="kategori-badge">{{ $kat->artikels_count }}</span>
                        </a>
                    @empty
                        <p class="px-3 py-2 text-muted small mb-0">Belum ada kategori.</p>
                    @endforelse
                </div>
            </div>

            {{-- Slot sidebar tambahan dari halaman detail --}}
            @yield('sidebar_extra')

        </div>{{-- /col sidebar --}}

    </div>{{-- /row --}}
</div>{{-- /container --}}

{{-- ═══════════════════════════════════════════════════════ FOOTER ══ --}}
<footer>
    <div class="container text-center">
        <p class="mb-1">
            &copy; {{ date('Y') }} <strong>Blog CMS</strong>
            &mdash; Dibuat dengan Laravel &amp; Bootstrap 5
        </p>
        <p class="mb-0 small">
            <a href="{{ route('beranda') }}">Beranda</a>
        </p>
    </div>
</footer>

{{-- Bootstrap 5 JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>
