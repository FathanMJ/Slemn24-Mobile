<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_ProdukFoto extends Model
{
    use HasFactory;

    protected $table = 'produk_fotos';

    // Disable timestamps karena tabel menggunakan created_at/updated_at (bukan dibuat_pada/diperbarui_pada)
    public $timestamps = true;

    protected $fillable = [
        'produk_id',
        'nama_file',
    ];

    // Cast produk_id ke integer untuk memastikan kompatibilitas
    protected $casts = [
        'produk_id' => 'integer',
    ];

    // Relasi: Foto ini milik produk mana
    public function produk()
    {
        return $this->belongsTo(M_Produk::class, 'produk_id', 'id_produk');
    }
}
