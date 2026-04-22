# Alternatif WebSocket untuk Laravel 10

## ❌ Masalah

`beyondcode/laravel-websockets` tidak kompatibel dengan Laravel 10 karena dependency conflicts.

## ✅ Solusi: Gunakan Pusher.com (Recommended untuk Production)

Pusher adalah layanan WebSocket cloud yang mudah digunakan dan kompatibel dengan Laravel 10.

### Install

```bash
composer require pusher/pusher-php-server
```

### Setup

1. Daftar di https://pusher.com (free tier tersedia)
2. Buat app baru
3. Update `.env`:

```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=your-app-id
PUSHER_APP_KEY=your-app-key
PUSHER_APP_SECRET=your-app-secret
PUSHER_APP_CLUSTER=ap1
```

### Kelebihan
- ✅ Mudah setup
- ✅ Kompatibel Laravel 10
- ✅ Free tier: 200k messages/day
- ✅ Reliable & scalable

---

## ✅ Alternatif 2: Custom WebSocket dengan Ratchet (Self-hosted)

Jika ingin self-hosted tanpa dependency luar.

### Install

```bash
composer require ratchet/pawl
composer require cboden/ratchet
```

### Buat WebSocket Server

File: `app/WebSocket/WebSocketServer.php`

```php
<?php

namespace App\WebSocket;

use Ratchet\MessageComponentInterface;
use Ratchet\ConnectionInterface;
use Ratchet\Server\IoServer;
use Ratchet\Http\HttpServer;
use Ratchet\WebSocket\WsServer;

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
        echo "New connection! ({$conn->resourceId})\n";
    }

    public function onMessage(ConnectionInterface $from, $msg)
    {
        $data = json_decode($msg, true);
        
        if (isset($data['action'])) {
            switch ($data['action']) {
                case 'subscribe':
                    $this->subscribeToRoom($from, $data['room_id']);
                    break;
                case 'message':
                    $this->broadcastToRoom($data['room_id'], $msg, $from);
                    break;
            }
        }
    }

    public function onClose(ConnectionInterface $conn)
    {
        $this->clients->detach($conn);
        echo "Connection {$conn->resourceId} has disconnected\n";
    }

    public function onError(ConnectionInterface $conn, \Exception $e)
    {
        echo "An error has occurred: {$e->getMessage()}\n";
        $conn->close();
    }

    protected function subscribeToRoom(ConnectionInterface $conn, $roomId)
    {
        if (!isset($this->rooms[$roomId])) {
            $this->rooms[$roomId] = [];
        }
        $this->rooms[$roomId][$conn->resourceId] = $conn;
    }

    protected function broadcastToRoom($roomId, $message, ConnectionInterface $from)
    {
        if (isset($this->rooms[$roomId])) {
            foreach ($this->rooms[$roomId] as $client) {
                if ($client !== $from) {
                    $client->send($message);
                }
            }
        }
    }
}
```

### Run Server

File: `websocket-server.php` (root project)

```php
<?php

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

$server->run();
```

Run: `php websocket-server.php`

---

## ✅ Alternatif 3: Laravel Reverb (Laravel 11+)

Jika bisa upgrade ke Laravel 11, gunakan Laravel Reverb (official WebSocket server).

```bash
composer require laravel/reverb
php artisan reverb:install
php artisan reverb:start
```

---

## 🎯 Rekomendasi

**Untuk Development & Production:**
- Gunakan **Pusher.com** (paling mudah, reliable)

**Untuk Self-hosted:**
- Gunakan **Ratchet** (custom WebSocket server)

**Untuk Laravel 11:**
- Gunakan **Laravel Reverb** (official)

