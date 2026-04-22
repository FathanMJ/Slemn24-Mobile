<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_JenisUkuran extends Model
{
    use HasFactory;

    protected $table = 'jenis_ukuran';
    protected $primaryKey = 'id_jenis_ukuran';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'harga_tambahan_jenis_ukuran',
    ];

    /**
     * Relasi ke varian produk
     */
    public function varian()
    {
        return $this->hasMany(M_VarianProduk::class, 'jenis_ukuran_id', 'id_jenis_ukuran');
    }
}
