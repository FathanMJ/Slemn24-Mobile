# Quick Start - Pusher Live Chat ✅

## 🚀 Setup Cepat (5 Menit)

### 1. Update .env

Tambahkan ke `slemn24_web/.env`:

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

**PENTING:** Queue worker HARUS running!

---

## ✅ Selesai!

Sekarang sistem live chat sudah siap. Pesan akan otomatis di-broadcast ke semua client yang terhubung.

---

## 🧪 Test

1. **Kirim pesan via API:**
   ```
   POST /api/chat/rooms/1/messages
   Body: { "pesan": "Test message" }
   ```

2. **Check Pusher Dashboard:**
   - Buka https://dashboard.pusher.com
   - Pilih app Anda
   - Buka "Debug Console"
   - Anda akan melihat events realtime

3. **Test di Flutter:**
   ```dart
   final pusher = PusherService();
   pusher.onMessage = (data) {
     print('Received: ${data['pesan']}');
   };
   await pusher.connectToRoom('1');
   ```

---

## 📝 File yang Sudah Dibuat

### Backend
- ✅ `app/Events/ChatMessageSent.php`
- ✅ `app/Events/MessageRead.php`
- ✅ `routes/channels.php` (channel authorization)
- ✅ `config/app.php` (BroadcastServiceProvider enabled)

### Frontend
- ✅ `lib/services/pusher_service.dart`
- ✅ `lib/services/websocket_service.dart` (wrapper)
- ✅ `lib/config/pusher_config.dart`

---

## 🎉 Ready to Use!

Sistem live chat tanpa Firebase sudah siap digunakan dengan Pusher!

