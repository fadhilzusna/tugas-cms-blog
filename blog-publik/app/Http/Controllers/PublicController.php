<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\KategoriArtikel;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Ambil semua kategori beserta jumlah artikel untuk ditampilkan di sidebar.
     * Dipakai bersama di semua method agar tidak duplikasi.
     */
    private function getSidebarKategori()
    {
        return KategoriArtikel::withCount('artikels')
            ->orderBy('nama_kategori', 'asc')
            ->get();
    }

    // -------------------------------------------------------------------------
    // HALAMAN BERANDA
    // -------------------------------------------------------------------------

    /**
     * GET /
     * Menampilkan 5 artikel terbaru.
     * Jika ada filter kategori, tampilkan artikel dari kategori tersebut.
     */
    public function beranda(Request $request)
    {
        $idKategori = $request->query('kategori'); // ?kategori=3

        $query = Artikel::with(['penulis', 'kategori'])
            ->terbaru();

        // Filter berdasarkan kategori jika dipilih
        $kategoriAktif = null;
        if ($idKategori) {
            $query->byKategori((int) $idKategori);
            $kategoriAktif = KategoriArtikel::find($idKategori);
        }

        // Ambil 5 artikel terbaru (atau semua dalam kategori, max 12)
        $artikels = $idKategori
            ? $query->paginate(9)->appends(['kategori' => $idKategori])
            : $query->limit(5)->get();

        $semuaKategori = $this->getSidebarKategori();

        return view('public.beranda', compact(
            'artikels',
            'semuaKategori',
            'kategoriAktif',
            'idKategori'
        ));
    }

    // -------------------------------------------------------------------------
    // HALAMAN DETAIL ARTIKEL
    // -------------------------------------------------------------------------

    /**
     * GET /artikel/{id}
     * Menampilkan detail satu artikel dan 5 artikel terkait dari kategori yang sama.
     */
    public function detail(int $id)
    {
        // Ambil artikel beserta relasi penulis dan kategori
        $artikel = Artikel::with(['penulis', 'kategori'])->findOrFail($id);

        // Artikel terkait: dari kategori yang sama, kecuali artikel ini sendiri
        $artikelTerkait = Artikel::with(['penulis', 'kategori'])
            ->byKategori($artikel->id_kategori)
            ->where('id', '!=', $id)
            ->terbaru()
            ->limit(5)
            ->get();

        $semuaKategori = $this->getSidebarKategori();

        return view('public.detail', compact(
            'artikel',
            'artikelTerkait',
            'semuaKategori'
        ));
    }

    // -------------------------------------------------------------------------
    // FILTER ARTIKEL BERDASARKAN KATEGORI
    // -------------------------------------------------------------------------

    /**
     * GET /kategori/{id}
     * Menampilkan semua artikel dalam satu kategori tertentu.
     */
    public function filterKategori(int $id)
    {
        $kategoriAktif = KategoriArtikel::findOrFail($id);

        $artikels = Artikel::with(['penulis', 'kategori'])
            ->byKategori($id)
            ->terbaru()
            ->paginate(9);

        $semuaKategori = $this->getSidebarKategori();

        return view('public.beranda', compact(
            'artikels',
            'semuaKategori',
            'kategoriAktif'
        ));
    }
}
