<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_PembayaranHistory extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_history';
    protected $primaryKey = 'id_pembayaran_history';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null; // Tidak ada updated_at

    protected $fillable = [
        'pesanan_id',
        'custom_order_id',
        'metode',
        'status',
        'transaksi_id',
        'jumlah',
        'keterangan',
        'tipe', // DP, Pelunasan, Full
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'dibuat_pada' => 'datetime',
    ];

    /**
     * Relasi ke pesanan
     */
    public function pesanan()
    {
        return $this->belongsTo(M_Pesanan::class, 'pesanan_id', 'id_pesanan');
    }

    /**
     * Relasi ke custom order
     */
    public function customOrder()
    {
        return $this->belongsTo(M_CustomOrder::class, 'custom_order_id', 'id_custom_order');
    }
}

