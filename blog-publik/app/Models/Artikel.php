<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    // Nama tabel sesuai database yang sudah ada
    protected $table = 'artikel';

    // Tidak menggunakan timestamps bawaan Laravel (created_at, updated_at)
    public $timestamps = false;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'id_penulis',
        'id_kategori',
        'judul',
        'isi',
        'gambar',
        'hari_tanggal',
    ];

    /**
     * Relasi ke tabel penulis (Many-to-One).
     * Satu artikel ditulis oleh satu penulis.
     */
    public function penulis()
    {
        return $this->belongsTo(Penulis::class, 'id_penulis', 'id');
    }

    /**
     * Relasi ke tabel kategori_artikel (Many-to-One).
     * Satu artikel termasuk dalam satu kategori.
     */
    public function kategori()
    {
        return $this->belongsTo(KategoriArtikel::class, 'id_kategori', 'id');
    }

    /**
     * Accessor: URL lengkap gambar artikel.
     * Mengembalikan path yang bisa langsung dipakai di blade.
     */
    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar && file_exists(public_path('uploads_artikel/' . $this->gambar))) {
            return asset('uploads_artikel/' . $this->gambar);
        }

        // Gambar placeholder jika file tidak ditemukan
        return 'https://via.placeholder.com/400x250?text=No+Image';
    }

    /**
     * Scope: Ambil artikel berdasarkan kategori tertentu.
     */
    public function scopeByKategori($query, int $idKategori)
    {
        return $query->where('id_kategori', $idKategori);
    }

    /**
     * Scope: Ambil artikel terbaru (urut berdasarkan id DESC).
     * Kolom hari_tanggal disimpan sebagai string, bukan timestamp,
     * sehingga kita pakai id untuk menentukan urutan.
     */
    public function scopeTerbaru($query)
    {
        return $query->orderBy('id', 'desc');
    }
}
