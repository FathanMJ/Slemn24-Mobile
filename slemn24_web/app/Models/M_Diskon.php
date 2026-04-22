<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Diskon extends Model
{
    use HasFactory;

    protected $table = 'diskon';
    protected $primaryKey = 'id_diskon';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'kode',
        'persen',
        'mulai',
        'selesai',
        'minimal_jumlah',
    ];

    /**
     * Relasi ke pesanan
     */
    public function pesanan()
    {
        return $this->hasMany(M_Pesanan::class, 'diskon_id', 'id_diskon');
    }
}
