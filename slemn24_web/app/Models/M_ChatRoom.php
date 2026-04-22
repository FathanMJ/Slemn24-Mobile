<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_ChatRoom extends Model
{
    use HasFactory;

    protected $table = 'chat_rooms';
    protected $primaryKey = 'id_chat_room';

    const CREATED_AT = 'dibuat_pada';
    const UPDATED_AT = null;

    protected $fillable = [
        'pelanggan_id',
        'admin_id',
    ];

    /**
     * Relasi ke pelanggan
     */
    public function pelanggan()
    {
        return $this->belongsTo(M_Pelanggan::class, 'pelanggan_id', 'id_pelanggan');
    }

    /**
     * Relasi ke admin
     */
    public function admin()
    {
        return $this->belongsTo(M_Pelanggan::class, 'admin_id', 'id_pelanggan');
    }

    /**
     * Relasi ke chat messages
     */
    public function messages()
    {
        return $this->hasMany(M_ChatMessage::class, 'room_id', 'id_chat_room');
    }
}
