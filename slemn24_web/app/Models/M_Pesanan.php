<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Pesanan extends Model
{
    use HasFactory;

    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'pelanggan_id',
        'ongkir_id',
        'diskon_id',
        'metode_pembayaran',
        'status_pembayaran',
        'total',
        'alamat_pengiriman',
    ];

    /**
     * Relasi ke pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(M_Pelanggan::class, 'pelanggan_id', 'id_pelanggan');
    }

    /**
     * Relasi ke ongkir
     */
    public function ongkir()
    {
        return $this->belongsTo(M_Ongkir::class, 'ongkir_id', 'id_ongkir');
    }

    /**
     * Relasi ke diskon
     */
    public function diskon()
    {
        return $this->belongsTo(M_Diskon::class, 'diskon_id', 'id_diskon');
    }

    /**
     * Relasi ke order items
     */
    public function orderItems()
    {
        return $this->hasMany(M_OrderItem::class, 'pesanan_id', 'id_pesanan');
    }

    /**
     * Relasi ke pembayaran
     */
    public function pembayaran()
    {
        return $this->hasMany(M_Pembayaran::class, 'pesanan_id', 'id_pesanan');
    }

    /**
     * Relasi ke pengiriman
     */
    public function pengiriman()
    {
        return $this->hasMany(M_Pengiriman::class, 'pesanan_id', 'id_pesanan');
    }
}
