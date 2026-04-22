<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_ChatRoom;
use App\Models\M_ChatMessage;
use App\Models\M_Pelanggan;
use App\Events\ChatMessageSent;
use App\Events\MessageRead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApiChatController extends Controller
{
    /**
     * Get user's chat rooms
     */
    public function getRooms(Request $request)
    {
        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        $rooms = M_ChatRoom::with(['messages' => function($query) {
            $query->latest()->limit(1);
        }])
        ->where('pelanggan_id', $pelanggan->id_pelanggan)
        ->orderBy('dibuat_pada', 'desc')
        ->get();

        return response()->json([
            'success' => true,
            'data' => $rooms
        ]);
    }

    /**
     * Create new chat room
     */
    public function createRoom(Request $request)
    {
        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        // Check if room already exists
        $existingRoom = M_ChatRoom::where('pelanggan_id', $pelanggan->id_pelanggan)->first();

        if ($existingRoom) {
            return response()->json([
                'success' => true,
                'message' => 'Room already exists',
                'data' => $existingRoom
            ]);
        }

        $room = M_ChatRoom::create([
            'pelanggan_id' => $pelanggan->id_pelanggan,
            'admin_id' => null, // Will be assigned by admin
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Chat room created successfully',
            'data' => $room
        ], 201);
    }

    /**
     * Get messages in a room
     */
    public function getMessages(Request $request, $id)
    {
        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        $room = M_ChatRoom::where('id_chat_room', $id)
            ->where('pelanggan_id', $pelanggan->id_pelanggan)
            ->first();

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Chat room not found'
            ], 404);
        }

        $messages = M_ChatMessage::with('pengirim')
            ->where('room_id', $id)
            ->orderBy('dikirim_pada', 'asc')
            ->paginate(50);

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    }

    /**
     * Send message
     */
    public function sendMessage(Request $request, $id)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'pesan' => 'nullable|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240', // 10MB max
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        $room = M_ChatRoom::where('id_chat_room', $id)
            ->where('pelanggan_id', $pelanggan->id_pelanggan)
            ->first();

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Chat room not found'
            ], 404);
        }

        // Validasi: pesan atau file harus ada
        if (empty($request->pesan) && !$request->hasFile('file')) {
            return response()->json([
                'success' => false,
                'message' => 'Pesan atau file harus diisi'
            ], 422);
        }

        DB::beginTransaction();
        try {
            $fileUrl = null;
            $fileType = 'none';

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filePath = $file->store('public/chat-files');
                $fileUrl = Storage::url($filePath);

                // Determine file type
                $mimeType = $file->getMimeType();
                if (str_starts_with($mimeType, 'image/')) {
                    $fileType = 'image';
                } elseif (str_starts_with($mimeType, 'application/pdf')) {
                    $fileType = 'file';
                } else {
                    $fileType = 'file';
                }
            }

            $message = M_ChatMessage::create([
                'room_id' => $id,
                'pengirim_id' => $pelanggan->id_pelanggan,
                'pesan' => $request->pesan ?? '',
                'file_url' => $fileUrl,
                'file_type' => $fileType,
                'dibaca' => 0,
            ]);

            // Broadcast event untuk realtime (Pusher atau custom WebSocket)
            broadcast(new ChatMessageSent($message))->toOthers();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
                'data' => $message->load('pengirim')
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark message as read
     */
    public function markAsRead(Request $request, $id)
    {
        $message = M_ChatMessage::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $message->update(['dibaca' => 1]);

        // Broadcast read event
        broadcast(new MessageRead($message))->toOthers();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read'
        ]);
    }

    /**
     * Mark all messages in room as read
     */
    public function markRoomAsRead(Request $request, $id)
    {
        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        $room = M_ChatRoom::where('id_chat_room', $id)
            ->where('pelanggan_id', $pelanggan->id_pelanggan)
            ->first();

        if (!$room) {
            return response()->json([
                'success' => false,
                'message' => 'Chat room not found'
            ], 404);
        }

        // Mark all unread messages as read
        $updated = M_ChatMessage::where('room_id', $id)
            ->where('dibaca', 0)
            ->where('pengirim_id', '!=', $pelanggan->id_pelanggan) // Only mark messages from others
            ->update(['dibaca' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'All messages marked as read',
            'updated_count' => $updated
        ]);
    }
}
