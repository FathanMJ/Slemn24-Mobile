# Install Laravel WebSocket untuk Live Chat

## Langkah 1: Install Dependencies

```bash
cd slemn24_web
composer require beyondcode/laravel-websockets
composer require pusher/pusher-php-server
```

## Langkah 2: Publish Config & Migrations

```bash
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="migrations"
php artisan migrate
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="config"
```

## Langkah 3: Update .env

Tambahkan ke file `.env`:

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=local
PUSHER_APP_KEY=local-key
PUSHER_APP_SECRET=local-secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

## Langkah 4: Update config/broadcasting.php

Pastikan config sudah benar (sudah otomatis ter-update).

## Langkah 5: Run WebSocket Server

```bash
php artisan websockets:serve
```

Server akan berjalan di: `http://127.0.0.1:6001`

## Langkah 6: Run Queue Worker (untuk Broadcasting)

Buka terminal baru:

```bash
php artisan queue:work
```

atau untuk development:

```bash
php artisan queue:listen
```

## Langkah 7: Test WebSocket Dashboard

Buka browser: `http://your-app-url/laravel-websockets`

## ✅ Selesai!

Sekarang WebSocket server sudah running dan siap untuk live chat.

---

## Troubleshooting

### Error: Port 6001 already in use
```bash
# Cek process yang menggunakan port 6001
netstat -ano | findstr :6001

# Kill process (Windows)
taskkill /PID <process_id> /F
```

### Error: Queue not processing
- Pastikan `php artisan queue:work` running
- Cek `QUEUE_CONNECTION=database` di .env
- Run migration: `php artisan queue:table && php artisan migrate`

### Error: Broadcasting tidak bekerja
- Pastikan `BROADCAST_DRIVER=pusher` di .env
- Restart queue worker
- Cek logs: `storage/logs/laravel.log`

