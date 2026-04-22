<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_OrderItem extends Model
{
    use HasFactory;

    protected $table = 'order_items';
    protected $primaryKey = 'id_order_item';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'pesanan_id',
        'varian_id',
        'jumlah',
        'harga',
    ];

    /**
     * Relasi ke pesanan
     */
    public function pesanan()
    {
        return $this->belongsTo(M_Pesanan::class, 'pesanan_id', 'id_pesanan');
    }

    /**
     * Relasi ke varian produk
     */
    public function varian()
    {
        return $this->belongsTo(M_VarianProduk::class, 'varian_id', 'id_varian');
    }

    /**
     * Relasi ke custom orders
     */
    public function customOrder()
    {
        return $this->hasOne(M_CustomOrder::class, 'order_item_id', 'id_order_item');
    }
}
