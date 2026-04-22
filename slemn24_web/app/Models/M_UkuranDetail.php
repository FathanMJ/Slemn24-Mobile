<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_UkuranDetail extends Model
{
    use HasFactory;

    protected $table = 'ukuran_detail';
    protected $primaryKey = 'id_ukuran_detail';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'harga_tambahan_ukuran_detail',
    ];

    /**
     * Relasi ke varian produk
     */
    public function varian()
    {
        return $this->hasMany(M_VarianProduk::class, 'ukuran_detail_id', 'id_ukuran_detail');
    }
}
