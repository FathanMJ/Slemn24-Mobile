<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Ongkir extends Model
{
    use HasFactory;

    protected $table = 'ongkir';
    protected $primaryKey = 'id_ongkir';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'kurir',
        'layanan',
        'harga',
        'estimasi',
    ];

    /**
     * Relasi ke pesanan
     */
    public function pesanan()
    {
        return $this->hasMany(M_Pesanan::class, 'ongkir_id', 'id_ongkir');
    }
}
