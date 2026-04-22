<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class M_ChatMessage extends Model
{
    use HasFactory;

    protected $table = 'chat_messages';
    protected $primaryKey = 'id_chat_message';

    const CREATED_AT = 'dikirim_pada';
    const UPDATED_AT = null;

    protected $fillable = [
        'room_id',
        'pengirim_id',
        'pesan',
        'file_url',
        'file_type',
        'dibaca',
    ];

    /**
     * Relasi ke chat room
     */
    public function chatRoom()
    {
        return $this->belongsTo(M_ChatRoom::class, 'room_id', 'id_chat_room');
    }

    /**
     * Relasi ke pengirim (pelanggan)
     */
    public function pengirim()
    {
        return $this->belongsTo(M_Pelanggan::class, 'pengirim_id', 'id_pelanggan');
    }
}
