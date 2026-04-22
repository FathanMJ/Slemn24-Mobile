<?php

namespace App\Http\Controllers;

use App\Models\M_ChatRoom;
use App\Models\M_ChatMessage;
use Illuminate\Http\Request;

class C_Chat extends Controller
{
    public function index()
    {
        $rooms = M_ChatRoom::with(['pelanggan', 'admin'])
            ->latest('dibuat_pada')
            ->paginate(15);
        return view('chat.V_chat_index', compact('rooms'));
    }

    public function show($id)
    {
        $room = M_ChatRoom::with(['pelanggan', 'admin'])->findOrFail($id);
        $messages = M_ChatMessage::where('room_id', $id)->orderBy('dikirim_pada')->get();
        return view('chat.V_chat_show', compact('room', 'messages'));
    }

    public function send(Request $request, $id)
    {
        $request->validate([
            'content' => 'nullable|string',
            'file' => 'nullable|file|max:5120',
        ]);
        $room = M_ChatRoom::findOrFail($id);

        $msg = new M_ChatMessage();
        $msg->room_id = $room->id_chat_room ?? $room->id ?? $id;
        $msg->sender_type = 'admin';
        $msg->sender_id = auth()->id();
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('chat', 'public');
            $msg->file_path = $path;
        }
        $msg->content = $request->content;
        $msg->dikirim_pada = now();
        $msg->save();

        return back()->with('success', 'Pesan terkirim');
    }
}
