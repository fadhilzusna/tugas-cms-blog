<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penulis extends Model
{
    // Nama tabel sesuai database yang sudah ada
    protected $table = 'penulis';

    // Tidak ada timestamps bawaan Laravel
    public $timestamps = false;

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'nama_depan',
        'nama_belakang',
        'user_name',
        'password',
        'foto',
    ];

    // Sembunyikan kolom sensitif dari serialisasi (JSON / array)
    protected $hidden = ['password'];

    /**
     * Relasi ke tabel artikel (One-to-Many).
     * Satu penulis bisa memiliki banyak artikel.
     */
    public function artikels()
    {
        return $this->hasMany(Artikel::class, 'id_penulis', 'id');
    }

    /**
     * Accessor: Nama lengkap penulis (nama_depan + nama_belakang).
     */
    public function getNamaLengkapAttribute(): string
    {
        return trim($this->nama_depan . ' ' . $this->nama_belakang);
    }

    /**
     * Accessor: URL lengkap foto penulis.
     * Fallback ke default.png jika foto tidak ada.
     */
    public function getFotoUrlAttribute(): string
    {
        $foto = $this->foto;

        if ($foto && $foto !== 'default.png' && file_exists(public_path('uploads_penulis/' . $foto))) {
            return asset('uploads_penulis/' . $foto);
        }

        // Coba foto default
        if (file_exists(public_path('uploads_penulis/default.png'))) {
            return asset('uploads_penulis/default.png');
        }

        return 'https://via.placeholder.com/60x60?text=P';
    }
}
