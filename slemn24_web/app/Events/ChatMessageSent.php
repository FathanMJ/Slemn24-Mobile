<?php

namespace App\Events;

use App\Models\M_ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ChatMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(M_ChatMessage $message)
    {
        $this->message = $message->load('pengirim');
    }

    /**
     * Get the channels the event should broadcast on.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('private-chat-room.' . $this->message->room_id),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id_chat_message,
            'room_id' => $this->message->room_id,
            'pengirim_id' => $this->message->pengirim_id,
            'pengirim' => [
                'id' => $this->message->pengirim->id_pelanggan ?? null,
                'nama' => $this->message->pengirim->nama ?? 'Admin',
            ],
            'pesan' => $this->message->pesan,
            'file_url' => $this->message->file_url,
            'file_type' => $this->message->file_type,
            'dibaca' => $this->message->dibaca,
            'dikirim_pada' => $this->message->dikirim_pada->toISOString(),
        ];
    }
}

