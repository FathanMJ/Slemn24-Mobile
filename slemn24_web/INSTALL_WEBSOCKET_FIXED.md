# Install WebSocket untuk Laravel 10 - FIXED

## ❌ Masalah

`beyondcode/laravel-websockets` tidak kompatibel dengan Laravel 10.

## ✅ Solusi: Gunakan Pusher

### Langkah 1: Install Pusher

```bash
cd slemn24_web
composer require pusher/pusher-php-server
```

### Langkah 2: Daftar di Pusher.com

1. Buka https://pusher.com
2. Sign up (gratis)
3. Create app baru
4. Pilih cluster: `ap1` (Asia Pacific) atau `mt1` (US)
5. Copy credentials:
   - App ID
   - Key
   - Secret
   - Cluster

### Langkah 3: Update .env

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=1234567
PUSHER_APP_KEY=abcdef123456
PUSHER_APP_SECRET=secret123456
PUSHER_APP_CLUSTER=ap1
```

### Langkah 4: Pastikan Broadcasting Aktif

Di `ApiChatController.php`, line ini harus aktif:

```php
broadcast(new ChatMessageSent($message))->toOthers();
```

### Langkah 5: Run Queue Worker

```bash
php artisan queue:work
```

Queue worker akan memproses broadcasting events ke Pusher.

---

## 🎯 Alternatif: Custom WebSocket dengan Ratchet

Jika ingin self-hosted tanpa Pusher:

### Install Ratchet

```bash
composer require ratchet/pawl cboden/ratchet
```

### Run Custom Server

```bash
php websocket-server.php
```

Server akan berjalan di `ws://127.0.0.1:6001`

### Update Flutter

Gunakan `WebSocketService` yang sudah dibuat, tapi update URL ke:

```dart
final wsUrl = 'ws://your-server-ip:6001';
```

---

## 📊 Perbandingan

| Fitur | Pusher | Ratchet (Custom) |
|-------|--------|------------------|
| Setup | Mudah | Sedang |
| Cost | Free tier 200k/day | Gratis |
| Maintenance | Pusher handle | Self-maintain |
| Scalability | Auto-scale | Manual |
| Recommended | ✅ Production | ✅ Development |

---

## ✅ Rekomendasi

**Untuk Development & Production:**
- Gunakan **Pusher** (paling mudah, reliable, free tier cukup)

**Untuk Self-hosted:**
- Gunakan **Ratchet** (file sudah dibuat di `websocket-server.php`)

