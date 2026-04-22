<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_CollarType extends Model
{
    use HasFactory;

    protected $table = 'collar_type';
    protected $primaryKey = 'id_collar';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'harga_tambahan_collar',
        'foto',
    ];

    /**
     * Relasi ke custom orders
     */
    public function customOrders()
    {
        return $this->hasMany(M_CustomOrder::class, 'collar_type_id', 'id_collar');
    }
}
