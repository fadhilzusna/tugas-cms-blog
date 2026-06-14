<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriArtikel extends Model
{
    // Nama tabel sesuai database yang sudah ada
    protected $table = 'kategori_artikel';

    // Tidak ada timestamps bawaan Laravel
    public $timestamps = false;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'nama_kategori',
        'keterangan',
    ];

    /**
     * Relasi ke tabel artikel (One-to-Many).
     * Satu kategori bisa memiliki banyak artikel.
     */
    public function artikels()
    {
        return $this->hasMany(Artikel::class, 'id_kategori', 'id');
    }

    /**
     * Accessor: Jumlah artikel dalam kategori ini.
     * Lebih efisien dengan withCount() di controller.
     */
    public function getJumlahArtikelAttribute(): int
    {
        return $this->artikels()->count();
    }
}
