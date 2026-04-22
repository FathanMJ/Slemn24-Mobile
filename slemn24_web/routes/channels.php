<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\M_ChatRoom;
use App\Models\M_Pelanggan;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

// Public channel example
// Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
//     return (int) $user->id === (int) $id;
// });

// Chat room private channel
Broadcast::channel('private-chat-room.{roomId}', function ($user, $roomId) {
    $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

    if (!$pelanggan) {
        return false;
    }

    // Check if user is part of this room (as pelanggan or admin)
    $room = M_ChatRoom::where('id_chat_room', $roomId)
        ->where(function($query) use ($pelanggan) {
            $query->where('pelanggan_id', $pelanggan->id_pelanggan)
                  ->orWhere('admin_id', $pelanggan->id_pelanggan);
        })
        ->first();

    if ($room) {
        return [
            'id' => $user->id_user,
            'nama' => $pelanggan->nama ?? $user->nama,
            'role' => $user->role,
        ];
    }

    return false;
});
