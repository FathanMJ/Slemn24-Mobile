<?php

/**
 * Laravel Custom WebSocket Server menggunakan Ratchet
 *
 * ⚠️ CATATAN PENTING:
 *
 * File ini TIDAK DIGUNAKAN jika menggunakan Pusher (recommended).
 * File ini hanya untuk alternatif self-hosted WebSocket dengan Ratchet.
 *
 * Untuk menggunakan file ini:
 * 1. Install Ratchet: composer require ratchet/pawl cboden/ratchet
 * 2. Uncomment code di app/WebSocket/WebSocketServer.php
 * 3. Run: php websocket-server.php
 *
 * Untuk menggunakan Pusher (RECOMMENDED - sudah diimplementasikan):
 * - File ini TIDAK diperlukan
 * - Gunakan PusherService di Flutter
 * - Broadcasting otomatis via Laravel Events
 * - Tidak perlu run server terpisah
 *
 * ============================================
 *
 * Jika ingin menggunakan Ratchet (self-hosted),
 * uncomment code di bawah ini:
 */

/*
require __DIR__.'/vendor/autoload.php';

use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;
use App\WebSocket\WebSocketServer;

$server = IoServer::factory(
    new HttpServer(
        new WsServer(
            new WebSocketServer()
        )
    ),
    6001
);

echo "WebSocket server started on ws://127.0.0.1:6001\n";
echo "Press Ctrl+C to stop the server\n";
$server->run();
*/

echo "⚠️  WebSocket server menggunakan Ratchet tidak aktif.\n";
echo "💡 Gunakan Pusher untuk live chat (sudah diimplementasikan).\n";
echo "📖 Lihat PUSHER_SETUP_COMPLETE.md untuk setup Pusher.\n";
