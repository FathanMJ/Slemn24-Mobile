<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = 'diperbarui_pada';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'alamat',
        'telepon',
        'user_id',
    ];

    /**
     * Relasi ke user
     */
    public function user()
    {
        return $this->belongsTo(M_User::class, 'user_id', 'id_user');
    }

    /**
     * Relasi ke pesanan
     */
    public function pesanan()
    {
        return $this->hasMany(M_Pesanan::class, 'pelanggan_id', 'id_pelanggan');
    }

    /**
     * Relasi ke chat rooms
     */
    public function chatRooms()
    {
        return $this->hasMany(M_ChatRoom::class, 'pelanggan_id', 'id_pelanggan');
    }
}
