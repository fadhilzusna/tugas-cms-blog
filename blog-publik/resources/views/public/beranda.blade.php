@extends('layouts.public')

@section('title', isset($kategoriAktif) && $kategoriAktif ? 'Kategori: ' . $kategoriAktif->nama_kategori : 'Beranda')

@section('konten')

    {{-- ── Header section ── --}}
    @if(isset($kategoriAktif) && $kategoriAktif)
        {{-- Tampilkan header kategori aktif --}}
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h2 class="section-title mb-1">
                    <i class="bi bi-tag-fill me-1 text-primary"></i>{{ $kategoriAktif->nama_kategori }}
                </h2>
                @if($kategoriAktif->keterangan)
                    <p class="text-muted small mb-0">{{ $kategoriAktif->keterangan }}</p>
                @endif
            </div>
            {{-- Tombol kembali ke beranda --}}
            <a href="{{ route('beranda') }}" class="btn-kembali">
                <i class="bi bi-arrow-left"></i> Beranda
            </a>
        </div>
    @else
        <h2 class="section-title">
            <i class="bi bi-newspaper me-1"></i>5 Artikel Terbaru
        </h2>
    @endif

    {{-- ── Grid Artikel ── --}}
    @if($artikels->isEmpty())
        <div class="alert alert-info d-flex align-items-center gap-2" role="alert">
            <i class="bi bi-info-circle-fill"></i>
            <span>Belum ada artikel
                @if(isset($kategoriAktif) && $kategoriAktif)
                    dalam kategori <strong>{{ $kategoriAktif->nama_kategori }}</strong>
                @endif
            .</span>
        </div>
    @else
        <div class="row g-4">
            @foreach($artikels as $item)
                <div class="col-md-6">
                    <div class="artikel-card">

                        {{-- Gambar artikel --}}
                        <a href="{{ route('artikel.detail', $item->id) }}">
                            <img src="{{ $item->gambar_url }}"
                                 alt="{{ $item->judul }}"
                                 class="artikel-card-img">
                        </a>

                        <div class="artikel-card-body">
                            {{-- Badge kategori --}}
                            <a href="{{ route('kategori.filter', $item->id_kategori) }}"
                               class="artikel-kategori-badge">
                                {{ $item->kategori->nama_kategori ?? '-' }}
                            </a>

                            {{-- Judul --}}
                            <h5 class="artikel-judul">
                                <a href="{{ route('artikel.detail', $item->id) }}"
                                   class="text-decoration-none text-dark">
                                    {{ $item->judul }}
                                </a>
                            </h5>

                            {{-- Meta (penulis + tanggal) --}}
                            <div class="artikel-meta mb-2">
                                <span>
                                    <i class="bi bi-person-fill"></i>
                                    {{ $item->penulis->nama_lengkap ?? 'Anonim' }}
                                </span>
                                <span class="ms-2">
                                    <i class="bi bi-calendar3"></i>
                                    {{ $item->hari_tanggal }}
                                </span>
                            </div>

                            {{-- Ringkasan isi --}}
                            <p class="artikel-ringkasan">
                                {{ Str::limit(strip_tags($item->isi), 120) }}
                            </p>

                            {{-- Link baca selengkapnya --}}
                            <a href="{{ route('artikel.detail', $item->id) }}"
                               class="btn btn-sm btn-outline-primary mt-2">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination (hanya muncul jika filter kategori aktif) --}}
        @if(isset($kategoriAktif) && $kategoriAktif && $artikels instanceof \Illuminate\Pagination\LengthAwarePaginator)
            <div class="mt-4 d-flex justify-content-center">
                {{ $artikels->links() }}
            </div>
        @endif
    @endif

@endsection
