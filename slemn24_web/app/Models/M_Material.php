<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Material extends Model
{
    use HasFactory;

    protected $table = 'material';
    protected $primaryKey = 'id_material';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'deskripsi',
        'harga_tambahan_material',
        'foto',
    ];

    /**
     * Relasi ke varian produk
     */
    public function varian()
    {
        return $this->hasMany(M_VarianProduk::class, 'material_id', 'id_material');
    }
}
