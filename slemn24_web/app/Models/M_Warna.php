<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Warna extends Model
{
    use HasFactory;

    protected $table = 'warna';
    protected $primaryKey = 'id_warna';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'kode_hex',
    ];
}
