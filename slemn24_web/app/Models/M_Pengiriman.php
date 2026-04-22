<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Pengiriman extends Model
{
    use HasFactory;

    protected $table = 'pengiriman';
    protected $primaryKey = 'id_pengiriman';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'pesanan_id',
        'kurir',
        'layanan',
        'resi',
        'status',
        'tanggal_kirim',
        'tanggal_sampai',
    ];

    /**
     * Relasi ke pesanan
     */
    public function pesanan()
    {
        return $this->belongsTo(M_Pesanan::class, 'pesanan_id', 'id_pesanan');
    }
}
