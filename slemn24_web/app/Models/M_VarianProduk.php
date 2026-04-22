<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_VarianProduk extends Model
{
    use HasFactory;

    protected $table = 'varian_produk';
    protected $primaryKey = 'id_varian';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'produk_id',
        'jenis_ukuran_id',
        'ukuran_detail_id',
        'harga_tambahan',
        'stok',
        'material_id',
        'panjang_lengan_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'harga_tambahan' => 'float',
    ];

    /**
     * Relasi ke produk
     */
    public function produk()
    {
        return $this->belongsTo(M_Produk::class, 'produk_id', 'id_produk');
    }

    /**
     * Relasi ke jenis ukuran
     */
    public function jenisUkuran()
    {
        return $this->belongsTo(M_JenisUkuran::class, 'jenis_ukuran_id', 'id_jenis_ukuran');
    }

    /**
     * Relasi ke ukuran detail
     */
    public function ukuranDetail()
    {
        return $this->belongsTo(M_UkuranDetail::class, 'ukuran_detail_id', 'id_ukuran_detail');
    }

    /**
     * Relasi ke material
     */
    public function material()
    {
        return $this->belongsTo(M_Material::class, 'material_id', 'id_material');
    }

    /**
     * Relasi ke panjang lengan
     */
    public function panjangLengan()
    {
        return $this->belongsTo(M_PanjangLengan::class, 'panjang_lengan_id', 'id_panjang_lengan');
    }
}
