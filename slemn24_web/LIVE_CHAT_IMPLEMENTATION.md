# Implementasi Live Chat Tanpa Firebase

## ✅ Yang Telah Diimplementasikan

### 1. Backend (Laravel)

#### A. Events untuk Broadcasting
- ✅ `ChatMessageSent` - Event saat pesan dikirim
- ✅ `MessageRead` - Event saat pesan dibaca

#### B. API Endpoints
- ✅ `GET /api/chat/rooms` - Get semua chat rooms user
- ✅ `POST /api/chat/rooms` - Buat chat room baru
- ✅ `GET /api/chat/rooms/{id}/messages` - Get pesan dalam room
- ✅ `POST /api/chat/rooms/{id}/messages` - Kirim pesan (dengan file support)
- ✅ `PUT /api/chat/messages/{id}/read` - Mark pesan sebagai dibaca
- ✅ `PUT /api/chat/rooms/{id}/read` - Mark semua pesan dalam room sebagai dibaca

#### C. WebSocket Setup
- ✅ Channel authorization di `routes/channels.php`
- ✅ Private channel: `chat-room.{roomId}`
- ✅ Broadcasting events saat pesan dikirim/dibaca

### 2. Frontend (Flutter)

#### A. WebSocket Service
- ✅ `WebSocketService` - Service untuk connect ke Laravel WebSocket
- ✅ Support private channel dengan authentication
- ✅ Callbacks untuk onMessage, onRead, onConnected, onDisconnected

### 3. Database
- ✅ Tabel `chat_rooms` sudah ada
- ✅ Tabel `chat_messages` sudah ada
- ✅ Relasi sudah terdefinisi di models

---

## 📋 Setup Instructions

### 1. Install Laravel WebSocket

```bash
cd slemn24_web
composer require beyondcode/laravel-websockets
composer require pusher/pusher-php-server
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="migrations"
php artisan migrate
php artisan vendor:publish --provider="BeyondCode\LaravelWebSockets\WebSocketsServiceProvider" --tag="config"
```

### 2. Update .env

```env
BROADCAST_DRIVER=pusher
PUSHER_APP_ID=local
PUSHER_APP_KEY=local-key
PUSHER_APP_SECRET=local-secret
PUSHER_HOST=127.0.0.1
PUSHER_PORT=6001
PUSHER_SCHEME=http
```

### 3. Install Flutter Dependencies

Tambahkan ke `pubspec.yaml`:

```yaml
dependencies:
  web_socket_channel: ^2.4.0
```

Kemudian:

```bash
cd flutter_project_new
flutter pub get
```

### 4. Run WebSocket Server

```bash
cd slemn24_web
php artisan websockets:serve
```

### 5. Run Laravel Queue (untuk broadcasting)

```bash
php artisan queue:work
```

atau untuk development:

```bash
php artisan queue:listen
```

---

## 🔄 Alur Live Chat

### A. Pelanggan Membuka Chat

1. Flutter panggil: `POST /api/chat/rooms`
2. Laravel cek apakah room sudah ada
3. Jika belum, buat room baru di MySQL
4. Return `room_id`
5. Flutter connect ke WebSocket: `chat-room.{room_id}`

### B. Pelanggan Mengirim Pesan

1. Flutter kirim: `POST /api/chat/rooms/{id}/messages`
   - Body: `{ "pesan": "Halo admin...", "file": null }`
2. Laravel:
   - Simpan ke MySQL (`chat_messages`)
   - Broadcast event `ChatMessageSent` ke WebSocket
3. WebSocket mengirim ke:
   - Admin web panel (realtime)
   - Pelanggan lain yang terhubung (realtime)

### C. Pelanggan Mengirim File/Gambar

1. Flutter kirim: `POST /api/chat/rooms/{id}/messages`
   - Form-data: `pesan`, `file` (gambar/PDF)
2. Laravel:
   - Upload file ke storage
   - Simpan metadata ke MySQL
   - Broadcast event dengan `file_url`
3. Semua client menerima pesan dengan file realtime

### D. Admin Membalas

1. Admin di web panel kirim pesan
2. Laravel simpan & broadcast
3. Flutter menerima via WebSocket realtime

### E. Mark as Read

1. Pelanggan buka chat → `PUT /api/chat/rooms/{id}/read`
2. Laravel update semua pesan unread → `dibaca = 1`
3. Broadcast event `MessageRead`
4. Admin melihat status "sudah dibaca"

---

## 🛠️ Penggunaan di Flutter

### 1. Connect ke WebSocket

```dart
final wsService = WebSocketService();

// Set callbacks
wsService.onMessage = (data) {
  // Handle new message
  print('New message: ${data['pesan']}');
};

wsService.onRead = (data) {
  // Handle read receipt
  print('Message read: ${data['message_id']}');
};

// Connect to room
await wsService.connect(roomId);
```

### 2. Send Message

```dart
// Via HTTP API (recommended)
final response = await http.post(
  Uri.parse('$baseUrl/api/chat/rooms/$roomId/messages'),
  headers: {'Authorization': 'Bearer $token'},
  body: {'pesan': 'Hello admin'},
);

// WebSocket akan otomatis broadcast ke semua client
```

### 3. Disconnect

```dart
await wsService.disconnect();
```

---

## 📊 Struktur Database

### chat_rooms
```sql
id_chat_room (PK)
pelanggan_id (FK)
admin_id (FK, nullable)
dibuat_pada
```

### chat_messages
```sql
id_chat_message (PK)
room_id (FK)
pengirim_id (FK)
pesan (text)
file_url (varchar, nullable)
file_type (enum: image, file, none)
dibaca (boolean)
dikirim_pada (timestamp)
```

---

## 🔧 Configuration

### Laravel WebSocket Config

File: `config/websockets.php`

```php
'apps' => [
    [
        'id' => env('PUSHER_APP_ID', 'local'),
        'name' => env('APP_NAME'),
        'key' => env('PUSHER_APP_KEY', 'local-key'),
        'secret' => env('PUSHER_APP_SECRET', 'local-secret'),
        'enable_client_messages' => false,
        'enable_statistics' => true,
    ],
],
```

### Flutter WebSocket Config

Update `WebSocketService` dengan base URL yang benar:

```dart
_baseUrl = 'http://your-laravel-url:8000';
_wsUrl = 'ws://your-laravel-url:6001';
```

---

## ✅ Testing Checklist

- [ ] Install Laravel WebSocket dependencies
- [ ] Setup .env untuk broadcasting
- [ ] Run `php artisan websockets:serve`
- [ ] Run `php artisan queue:work`
- [ ] Test create room dari Flutter
- [ ] Test send message dari Flutter
- [ ] Test receive message realtime di Flutter
- [ ] Test send file/gambar
- [ ] Test mark as read
- [ ] Test admin reply dari web panel
- [ ] Test realtime di web panel

---

## 🐛 Troubleshooting

### WebSocket tidak connect
- Pastikan `php artisan websockets:serve` running
- Cek port 6001 tidak terblokir firewall
- Cek .env `PUSHER_*` config

### Pesan tidak broadcast
- Pastikan `php artisan queue:work` running
- Cek `BROADCAST_DRIVER=pusher` di .env
- Cek logs: `storage/logs/laravel.log`

### Flutter tidak terima pesan
- Pastikan WebSocket connected
- Cek authorization token valid
- Cek channel name sesuai: `private-chat-room.{roomId}`

---

## 📝 Next Steps

1. **Update Chat Room Screen Flutter**
   - Integrate WebSocketService
   - Load messages dari API
   - Listen realtime messages
   - Update UI saat ada pesan baru

2. **Admin Web Panel**
   - Integrate Laravel Echo
   - Real-time chat interface
   - File upload support

3. **Notifications**
   - Push notification saat ada pesan baru
   - Badge count unread messages

4. **File Storage**
   - Setup S3 atau Cloudinary untuk production
   - Image compression
   - File size validation

