# Setup Pusher - FINAL INSTRUCTIONS ✅

## ✅ Yang Sudah Selesai

1. ✅ Installed `pusher/pusher-php-server`
2. ✅ Created `PusherService` untuk Flutter
3. ✅ Updated `WebSocketService` wrapper
4. ✅ Created `PusherConfig` dengan credentials
5. ✅ Enabled `BroadcastServiceProvider` di `config/app.php`
6. ✅ Updated `pubspec.yaml` dengan `pusher_channels_flutter`

## 📋 Langkah Setup (URGENT)

### 1. Update .env Laravel

Buka `slemn24_web/.env` dan tambahkan:

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=2086498
PUSHER_APP_KEY=af480d882007f0d206f1
PUSHER_APP_SECRET=bf8fd1061878496b06de
PUSHER_APP_CLUSTER=ap1
```

### 2. Install Flutter Package

```bash
cd flutter_project_new
flutter pub get
```

### 3. Run Queue Worker

```bash
cd slemn24_web
php artisan queue:work
```

**PENTING:** Queue worker HARUS running untuk broadcasting bekerja!

### 4. Test

1. Kirim pesan via API: `POST /api/chat/rooms/{id}/messages`
2. Check Pusher Debug Console di dashboard
3. Flutter akan menerima event realtime

---

## 🔧 Cara Menggunakan

### Di Flutter

```dart
// Initialize
final pusher = PusherService();
pusher.onMessage = (data) {
  print('New message: ${data['pesan']}');
  // Update UI dengan pesan baru
};

// Connect
await pusher.connectToRoom('room_id');
```

### Di Laravel

Pesan otomatis di-broadcast saat dikirim via API. Tidak perlu action tambahan.

---

## ✅ Checklist Final

- [ ] Update .env dengan credentials Pusher
- [ ] Run `flutter pub get`
- [ ] Run `php artisan queue:work`
- [ ] Test send message
- [ ] Check Pusher Debug Console
- [ ] Test receive di Flutter

---

## 🎉 Selesai!

Sistem live chat tanpa Firebase sudah siap menggunakan Pusher!

