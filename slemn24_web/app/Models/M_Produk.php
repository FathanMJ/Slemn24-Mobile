<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage; // <-- TAMBAHKAN INI

class M_Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga_dasar',
        'kategori_id',
        'tipe_produk',
        'stok',
    ];

    /**
     * Relasi ke kategori produk
     */
    public function kategori()
    {
        return $this->belongsTo(M_KategoriProduk::class, 'kategori_id', 'id_kategori');
    }

    /**
     * Relasi ke varian produk
     */
    public function varian()
    {
        return $this->hasMany(M_VarianProduk::class, 'produk_id', 'id_produk');
    }

    /**
     * Relasi ke foto produk (jika ada tabel foto terpisah)
     */
    public function fotos()
    {
        return $this->hasMany(M_ProdukFoto::class, 'produk_id', 'id_produk');
    }
    
    /**
     * Accessor untuk mendapatkan foto pertama
     */
    public function getFotoPertamaAttribute()
    {
        return $this->fotos->first();
    }

    /**
     * TAMBAHAN:
     * Event 'deleting' ini akan otomatis menghapus file foto
     * dari storage saat produk dihapus.
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function($produk) {
            foreach ($produk->fotos as $foto) {
                Storage::delete($foto->nama_file);
                // Record DB terhapus otomatis karena 'ON DELETE CASCADE'
            }
        });
    }
}
