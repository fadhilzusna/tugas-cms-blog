@extends('layouts.public')

@section('title', $artikel->judul)

@section('konten')

    {{-- ── Tombol kembali ke beranda ── --}}
    <div class="mb-3">
        <a href="{{ route('beranda') }}" class="btn-kembali">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>

    {{-- ═══════════════════════════════ KONTEN ARTIKEL ══ --}}
    <article class="bg-white rounded-3 border p-0 overflow-hidden shadow-sm">

        {{-- Gambar header --}}
        <div style="max-height:420px; overflow:hidden;">
            <img src="{{ $artikel->gambar_url }}"
                 alt="{{ $artikel->judul }}"
                 class="w-100"
                 style="object-fit:cover; max-height:420px; width:100%;">
        </div>

        <div class="p-4">

            {{-- Badge Kategori --}}
            <a href="{{ route('kategori.filter', $artikel->id_kategori) }}"
               class="artikel-kategori-badge mb-3">
                <i class="bi bi-tag-fill me-1"></i>{{ $artikel->kategori->nama_kategori ?? '-' }}
            </a>

            {{-- Judul --}}
            <h1 class="fw-bold text-dark mb-3" style="font-size:1.6rem; line-height:1.4;">
                {{ $artikel->judul }}
            </h1>

            {{-- Meta: Penulis + Tanggal --}}
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-3 border-bottom">

                {{-- Foto + nama penulis --}}
                @if($artikel->penulis)
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $artikel->penulis->foto_url }}"
                             alt="{{ $artikel->penulis->nama_lengkap }}"
                             class="rounded-circle"
                             style="width:42px; height:42px; object-fit:cover; border:2px solid #e2e8f0;">
                        <div>
                            <div class="fw-semibold text-dark" style="font-size:.9rem;">
                                {{ $artikel->penulis->nama_lengkap }}
                            </div>
                            <div class="text-muted" style="font-size:.76rem;">Penulis</div>
                        </div>
                    </div>
                @endif

                {{-- Tanggal terbit --}}
                <div class="text-muted" style="font-size:.85rem;">
                    <i class="bi bi-calendar3 me-1"></i>{{ $artikel->hari_tanggal }}
                </div>
            </div>

            {{-- Isi artikel --}}
            <div class="artikel-isi text-dark lh-lg" style="font-size:.97rem; white-space:pre-line;">
                {!! nl2br(e($artikel->isi)) !!}
            </div>

        </div>
    </article>

    {{-- ── Tombol kembali bawah ── --}}
    <div class="mt-4">
        <a href="{{ route('beranda') }}" class="btn-kembali">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
        <a href="{{ route('kategori.filter', $artikel->id_kategori) }}"
           class="btn-kembali ms-2">
            <i class="bi bi-tag"></i> Lihat Semua Kategori {{ $artikel->kategori->nama_kategori ?? '' }}
        </a>
    </div>

@endsection

{{-- ══════════════════════════════ WIDGET SIDEBAR: ARTIKEL TERKAIT ══ --}}
@section('sidebar_extra')

    <div class="sidebar-widget">
        <div class="sidebar-widget-header">
            <i class="bi bi-collection-fill"></i> Artikel Terkait
        </div>
        <div class="sidebar-widget-body px-3 pb-2 pt-1">

            @forelse($artikelTerkait as $terkait)
                <div class="d-flex gap-2 align-items-start py-2
                            {{ !$loop->last ? 'border-bottom' : '' }}">

                    {{-- Thumbnail kecil --}}
                    <a href="{{ route('artikel.detail', $terkait->id) }}"
                       class="flex-shrink-0">
                        <img src="{{ $terkait->gambar_url }}"
                             alt="{{ $terkait->judul }}"
                             class="rounded"
                             style="width:64px; height:50px; object-fit:cover;">
                    </a>

                    {{-- Judul & meta --}}
                    <div style="min-width:0;">
                        <a href="{{ route('artikel.detail', $terkait->id) }}"
                           class="text-decoration-none text-dark fw-semibold"
                           style="font-size:.85rem; display:-webkit-box;
                                  -webkit-line-clamp:2; -webkit-box-orient:vertical;
                                  overflow:hidden; line-height:1.4;">
                            {{ $terkait->judul }}
                        </a>
                        <div class="text-muted mt-1" style="font-size:.72rem;">
                            <i class="bi bi-calendar3"></i> {{ $terkait->hari_tanggal }}
                        </div>
                    </div>

                </div>
            @empty
                <p class="text-muted small py-2 mb-0 text-center">
                    Tidak ada artikel terkait.
                </p>
            @endforelse

        </div>
    </div>

@endsection
