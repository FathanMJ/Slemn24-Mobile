# Setup Pusher - COMPLETE ✅

## ✅ Yang Sudah Dilakukan

1. ✅ Installed `pusher/pusher-php-server` di Laravel
2. ✅ Created `PusherService` untuk Flutter
3. ✅ Updated `WebSocketService` untuk menggunakan Pusher
4. ✅ Created `PusherConfig` untuk menyimpan credentials
5. ✅ Updated `pubspec.yaml` dengan `pusher_channels_flutter`

## 📋 Langkah Selanjutnya

### 1. Update .env Laravel

Tambahkan ke `slemn24_web/.env`:

```env
BROADCAST_DRIVER=pusher

PUSHER_APP_ID=2086498
PUSHER_APP_KEY=af480d882007f0d206f1
PUSHER_APP_SECRET=bf8fd1061878496b06de
PUSHER_APP_CLUSTER=ap1
```

### 2. Install Flutter Dependencies

```bash
cd flutter_project_new
flutter pub get
```

### 3. Update PusherConfig (Optional)

Jika credentials berbeda, update di `lib/config/pusher_config.dart`:

```dart
static const String appKey = 'af480d882007f0d206f1';
static const String cluster = 'ap1';
```

### 4. Run Queue Worker

```bash
cd slemn24_web
php artisan queue:work
```

### 5. Test

1. **Laravel**: Kirim pesan via API
2. **Flutter**: Connect ke room dan listen events
3. **Pusher Dashboard**: Check Debug Console untuk melihat events

---

## 🔧 Cara Menggunakan di Flutter

```dart
// Initialize Pusher
final pusher = PusherService();
pusher.onMessage = (data) {
  print('New message: ${data['pesan']}');
};

// Connect to room
await pusher.connectToRoom('room_id_here');

// Atau gunakan WebSocketService (wrapper)
final ws = WebSocketService();
ws.onMessage = (data) {
  print('New message: ${data['pesan']}');
};
await ws.connect('room_id_here');
```

---

## 📊 File Structure

```
slemn24_web/
├── .env (update dengan credentials Pusher)
├── config/broadcasting.php (sudah benar)
└── app/
    └── Events/
        ├── ChatMessageSent.php ✅
        └── MessageRead.php ✅

flutter_project_new/
├── pubspec.yaml (sudah update)
└── lib/
    ├── config/
    │   └── pusher_config.dart ✅
    └── services/
        ├── pusher_service.dart ✅
        └── websocket_service.dart ✅ (wrapper)
```

---

## ✅ Checklist

- [ ] Update .env dengan credentials Pusher
- [ ] Run `flutter pub get`
- [ ] Run `php artisan queue:work`
- [ ] Test send message dari Laravel
- [ ] Test receive message di Flutter
- [ ] Check Pusher Debug Console

---

## 🐛 Troubleshooting

### Queue tidak memproses
- Pastikan `php artisan queue:work` running
- Cek `QUEUE_CONNECTION=database` di .env
- Run migration: `php artisan queue:table && php artisan migrate`

### Flutter tidak terima pesan
- Pastikan Pusher connected: check logs
- Cek credentials di `pusher_config.dart`
- Cek authorization di Laravel `routes/channels.php`

### Authorization failed
- Pastikan token valid di SharedPreferences
- Cek endpoint `/broadcasting/auth` accessible
- Cek `BroadcastServiceProvider` registered di `config/app.php`

