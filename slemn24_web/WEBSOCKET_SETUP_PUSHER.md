# Setup WebSocket dengan Pusher (Recommended)

## Langkah 1: Install Pusher

```bash
composer require pusher/pusher-php-server
```

## Langkah 2: Daftar di Pusher.com

1. Buka https://pusher.com
2. Buat akun gratis (free tier: 200k messages/day)
3. Buat app baru
4. Pilih cluster terdekat (misal: ap1 untuk Asia Pacific)

## Langkah 3: Update .env

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=your-app-id-dari-pusher
PUSHER_APP_KEY=your-app-key-dari-pusher
PUSHER_APP_SECRET=your-app-secret-dari-pusher
PUSHER_APP_CLUSTER=ap1
```

## Langkah 4: Update config/broadcasting.php

File sudah otomatis ter-update, pastikan config pusher sudah benar.

## Langkah 5: Uncomment Broadcasting di Controller

Di `ApiChatController.php`, pastikan line ini aktif:

```php
broadcast(new ChatMessageSent($message))->toOthers();
```

## Langkah 6: Run Queue Worker

```bash
php artisan queue:work
```

## ✅ Selesai!

Sekarang broadcasting akan otomatis dikirim ke Pusher, dan semua client yang subscribe ke channel akan menerima pesan realtime.

---

## Flutter Setup

Update `WebSocketService` untuk connect ke Pusher:

```dart
// Gunakan Pusher WebSocket URL
final wsUrl = 'wss://ws-ap1.pusher.com/app/$appKey?protocol=7&client=flutter&version=1.0.0';
```

atau gunakan package `pusher_channels_flutter`:

```yaml
dependencies:
  pusher_channels_flutter: ^2.0.0
```

