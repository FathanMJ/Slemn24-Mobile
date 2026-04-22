<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_PanjangLengan extends Model
{
    use HasFactory;

    protected $table = 'panjang_lengan';
    protected $primaryKey = 'id_panjang_lengan';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'harga_tambahan_panjang_lengan',
        'foto',
    ];

    /**
     * Relasi ke varian produk
     */
    public function varian()
    {
        return $this->hasMany(M_VarianProduk::class, 'panjang_lengan_id', 'id_panjang_lengan');
    }
}
