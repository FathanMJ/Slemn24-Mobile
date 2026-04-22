# Update .env dengan Credentials Pusher

## Credentials dari Pusher Dashboard

Berdasarkan screenshot yang Anda tunjukkan, berikut credentials Pusher:

```
PUSHER_APP_ID=2086498
PUSHER_APP_KEY=af480d882007f0d206f1
PUSHER_APP_SECRET=bf8fd1061878496b06de
PUSHER_APP_CLUSTER=ap1
```

## Update .env File

Tambahkan atau update di file `slemn24_web/.env`:

```env
# Broadcasting Configuration
BROADCAST_DRIVER=pusher

# Pusher Credentials
PUSHER_APP_ID=2086498
PUSHER_APP_KEY=af480d882007f0d206f1
PUSHER_APP_SECRET=bf8fd1061878496b06de
PUSHER_APP_CLUSTER=ap1

# Optional (default sudah benar)
# PUSHER_HOST=
# PUSHER_PORT=443
# PUSHER_SCHEME=https
```

## Verifikasi Config

Pastikan `config/broadcasting.php` sudah benar (sudah otomatis ter-update).

## Test Broadcasting

1. Run queue worker:
   ```bash
   php artisan queue:work
   ```

2. Test dari Laravel Tinker:
   ```bash
   php artisan tinker
   ```
   
   ```php
   event(new \App\Events\ChatMessageSent(\App\Models\M_ChatMessage::first()));
   ```

3. Check Pusher Debug Console di dashboard untuk melihat events.

## Flutter Configuration

Update `pusher_service.dart` dengan key yang sama:

```dart
static const String pusherKey = 'af480d882007f0d206f1';
static const String pusherCluster = 'ap1';
```

atau lebih baik, simpan di config file untuk mudah diubah.

