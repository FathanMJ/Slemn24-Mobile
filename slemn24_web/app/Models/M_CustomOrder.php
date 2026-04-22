<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_CustomOrder extends Model
{
    use HasFactory;

    protected $table = 'custom_orders';
    protected $primaryKey = 'id_custom_order';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'order_item_id',
        'file_desain',
        'catatan',
        'status',
        'material_id',
        'collar_type_id',
        'ukuran_opsional',
        'total_final',
        'dp',
        'status_pembayaran',
        'status_produksi',
    ];

    protected $casts = [
        'total_final' => 'decimal:2',
        'dp' => 'decimal:2',
        'ukuran_opsional' => 'boolean',
    ];

    /**
     * Relasi ke order item
     */
    public function orderItem()
    {
        return $this->belongsTo(M_OrderItem::class, 'order_item_id', 'id_order_item');
    }

    /**
     * Relasi ke material
     */
    public function material()
    {
        return $this->belongsTo(M_Material::class, 'material_id', 'id_material');
    }

    /**
     * Relasi ke collar type
     */
    public function collarType()
    {
        return $this->belongsTo(M_CollarType::class, 'collar_type_id', 'id_collar');
    }

    /**
     * Relasi ke pembayaran history
     */
    public function pembayaranHistory()
    {
        return $this->hasMany(M_PembayaranHistory::class, 'custom_order_id', 'id_custom_order');
    }

    /**
     * Hitung total yang sudah dibayar
     */
    public function getTotalPaidAttribute()
    {
        return $this->pembayaranHistory()
            ->where('status', 'berhasil')
            ->sum('jumlah');
    }

    /**
     * Hitung sisa pelunasan
     */
    public function getRemainingPaymentAttribute()
    {
        if (!$this->total_final) {
            return 0;
        }

        $totalPaid = $this->getTotalPaidAttribute();
        return max(0, $this->total_final - $totalPaid);
    }

    /**
     * Hitung DP yang harus dibayar (50% atau minimal)
     */
    public function calculateDP($minimalDP = 200000)
    {
        if (!$this->total_final) {
            return 0;
        }

        $dp50Percent = $this->total_final * 0.5;
        return max($dp50Percent, $minimalDP);
    }

    /**
     * Cek apakah DP sudah dibayar
     */
    public function isDPPaid()
    {
        return $this->status_pembayaran === 'dp_terbayar' ||
               $this->status_pembayaran === 'menunggu_pelunasan' ||
               $this->status_pembayaran === 'lunas';
    }

    /**
     * Cek apakah sudah lunas
     */
    public function isPaidOff()
    {
        return $this->status_pembayaran === 'lunas';
    }

    /**
     * Cek apakah bisa mulai produksi (DP sudah dibayar)
     */
    public function canStartProduction()
    {
        return $this->isDPPaid() && $this->status_produksi !== 'selesai';
    }

    /**
     * Cek apakah bisa dikirim (sudah lunas)
     */
    public function canBeShipped()
    {
        return $this->isPaidOff() && $this->status_produksi === 'siap_dikirim';
    }
}
