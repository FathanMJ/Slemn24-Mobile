<?php

namespace App\WebSocket;

/**
 * Custom WebSocket Server menggunakan Ratchet
 *
 * CATATAN: File ini TIDAK DIGUNAKAN jika menggunakan Pusher.
 * File ini hanya untuk alternatif self-hosted WebSocket dengan Ratchet.
 *
 * Untuk menggunakan file ini:
 * 1. Install Ratchet: composer require ratchet/pawl cboden/ratchet
 * 2. Run: php websocket-server.php
 *
 * Untuk menggunakan Pusher (RECOMMENDED):
 * - File ini TIDAK diperlukan
 * - Gunakan PusherService di Flutter
 * - Broadcasting otomatis via Laravel Events
 */

// Uncomment jika ingin menggunakan Ratchet (self-hosted)
/*
use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Illuminate\Support\Facades\Log;

class WebSocketServer implements MessageComponentInterface
{
    protected $clients;
    protected $rooms;

    public function __construct()
    {
        $this->clients = new \SplObjectStorage;
        $this->rooms = [];
    }

    public function onOpen(ConnectionInterface $conn)
    {
        $this->clients->attach($conn);
        Log::info("WebSocket: New connection ({$conn->resourceId})");
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        try {
            $data = json_decode($msg, true);

            if (!isset($data['action'])) {
                return;
            }

            switch ($data['action']) {
                case 'subscribe':
                    $this->subscribeToRoom($from, $data['room_id']);
                    break;

                case 'message':
                    $this->broadcastToRoom($data['room_id'], $msg, $from);
                    break;

                case 'ping':
                    $from->send(json_encode(['action' => 'pong']));
                    break;
            }
        } catch (\Exception $e) {
            Log::error("WebSocket error: " . $e->getMessage());
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);

        // Remove from all rooms
        foreach ($this->rooms as $roomId => $clients) {
            if (isset($clients[$conn->resourceId])) {
                unset($this->rooms[$roomId][$conn->resourceId]);
            }
        }

        Log::info("WebSocket: Connection {$conn->resourceId} disconnected");
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        Log::error("WebSocket error on connection {$conn->resourceId}: {$e->getMessage()}");
        $conn->close();
    }

    protected function subscribeToRoom(ConnectionInterface $conn, $roomId)
    {
        if (!isset($this->rooms[$roomId])) {
            $this->rooms[$roomId] = [];
        }
        $this->rooms[$roomId][$conn->resourceId] = $conn;
        Log::info("WebSocket: Client {$conn->resourceId} subscribed to room {$roomId}");
    }

    protected function broadcastToRoom($roomId, $message, ConnectionInterface $from)
    {
        if (isset($this->rooms[$roomId])) {
            foreach ($this->rooms[$roomId] as $client) {
                if ($client !== $from) {
                    $client->send($message);
                }
            }
            Log::info("WebSocket: Broadcasted message to room {$roomId}");
        }
    }
}
*/
