# Slemn24 Apparel System

Sistem e-commerce untuk penjualan baju custom dan regular dengan integrasi Flutter (mobile) dan Laravel (web admin).

## 🏗️ Arsitektur Sistem

### Frontend (Flutter Mobile)
- **Pengguna**: Pelanggan
- **Fungsi**: 
  - Registrasi/Login
  - Katalog produk
  - Custom order (desain sendiri)
  - Pembayaran (Midtrans)
  - Chat dengan admin
  - Tracking pesanan

### Backend (Laravel Web)
- **Pengguna**: Admin
- **Fungsi**:
  - Dashboard & laporan
  - Kelola produk & kategori
  - Verifikasi custom order
  - Kelola pesanan & pembayaran
  - Chat dengan pelanggan
  - Kelola data master

## 📊 Database Schema

### Tabel Utama
- `users` - Data user (admin/pelanggan)
- `pelanggan` - Data detail pelanggan
- `produk` - Data produk
- `kategori_produk` - Kategori produk
- `varian_produk` - Varian produk (ukuran, material, dll)
- `pesanan` - Data pesanan
- `order_items` - Item dalam pesanan
- `custom_orders` - Custom order
- `pembayaran` - Data pembayaran
- `pengiriman` - Data pengiriman
- `chat_rooms` - Room chat
- `chat_messages` - Pesan chat

### Tabel Master Data
- `jenis_ukuran` - Anak/Dewasa/Oversize
- `ukuran_detail` - S/M/L/XL/XXL
- `material` - Bahan baju
- `panjang_lengan` - Pendek/Panjang
- `collar_type` - Tipe kerah
- `warna` - Warna baju
- `ongkir` - Data ongkir
- `diskon` - Kode promo

## 🔧 Setup & Installation

### 1. Database Setup
```bash
# Import database schema
mysql -u root -p slemn24 < slemn24.sql

# Atau jalankan migration
php artisan migrate

# Seed data awal
php artisan db:seed
```

### 2. Laravel Setup
```bash
# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Configure database in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=slemn24
DB_USERNAME=root
DB_PASSWORD=

# Run server
php artisan serve
```

### 3. Storage Setup
```bash
# Create storage link
php artisan storage:link

# Set permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## 🚀 API Endpoints

### Authentication
- `POST /api/register` - Registrasi user
- `POST /api/login` - Login user
- `POST /api/logout` - Logout user
- `GET /api/user` - Get user data

### Produk
- `GET /api/produk` - List produk
- `GET /api/produk/{id}` - Detail produk
- `GET /api/produk/search?q={query}` - Search produk
- `GET /api/produk/kategori/{id}` - Produk by kategori

### Pesanan
- `GET /api/pesanan` - List pesanan user
- `POST /api/pesanan` - Create pesanan
- `GET /api/pesanan/{id}` - Detail pesanan
- `PUT /api/pesanan/{id}/status` - Update status

### Custom Order
- `GET /api/custom-order` - List custom order
- `POST /api/custom-order` - Create custom order
- `GET /api/custom-order/{id}` - Detail custom order
- `PUT /api/custom-order/{id}/status` - Update status

### Chat
- `GET /api/chat/rooms` - List chat rooms
- `POST /api/chat/rooms` - Create chat room
- `GET /api/chat/rooms/{id}/messages` - Get messages
- `POST /api/chat/rooms/{id}/messages` - Send message

### Tracking
- `GET /api/tracking/{resi}` - Track pesanan

## 🔐 Authentication

Sistem menggunakan Laravel Sanctum untuk API authentication:

```php
// Flutter request dengan token
headers: {
  'Authorization': 'Bearer {token}',
  'Accept': 'application/json',
  'Content-Type': 'application/json'
}
```

## 💳 Payment Integration

### Midtrans Setup
1. Daftar di [Midtrans](https://midtrans.com)
2. Get Server Key & Client Key
3. Configure di `.env`:
```env
MIDTRANS_SERVER_KEY=your_server_key
MIDTRANS_CLIENT_KEY=your_client_key
MIDTRANS_IS_PRODUCTION=false
```

### Payment Flow
1. User pilih metode pembayaran (Midtrans/COD)
2. Jika Midtrans → redirect ke Snap URL
3. Midtrans kirim notifikasi ke `/api/payment/notification`
4. System update status pembayaran

## 📱 Flutter Integration

### Login Flow
```dart
// Login request
POST /api/login
{
  "email": "user@example.com",
  "password": "password"
}

// Response
{
  "success": true,
  "data": {
    "user": {...},
    "token": "1|abc123...",
    "token_type": "Bearer"
  }
}
```

### Store Token
```dart
// Simpan token di Flutter Secure Storage
await storage.write(key: 'auth_token', value: token);
```

### API Request dengan Token
```dart
// Set header untuk setiap request
headers: {
  'Authorization': 'Bearer $token',
  'Accept': 'application/json',
}
```

## 🎨 Custom Order Flow

### 1. User Upload Desain
```dart
// Upload file desain
POST /api/custom-order
{
  "order_item_id": 1,
  "file_desain": [file],
  "catatan": "Tambahkan nomor 10",
  "material_id": 1,
  "collar_type_id": 1
}
```

### 2. Admin Review
- Admin lihat desain di web panel
- Admin bisa approve/reject
- Status: `menunggu_konfirmasi` → `disetujui` → `produksi` → `selesai`

### 3. Production
- Setelah disetujui, masuk ke produksi
- Admin update status ke `produksi`
- Setelah selesai, update ke `selesai`

## 💬 Chat System

### Real-time Chat
- Menggunakan API polling (bisa upgrade ke WebSocket)
- Support file upload (gambar, PDF)
- Status pesan: dibaca/belum dibaca

### Chat Flow
1. User buat chat room
2. Admin assign ke room
3. User & admin bisa kirim pesan
4. Support file upload untuk desain

## 📊 Admin Dashboard

### Features
- **Dashboard**: Statistik penjualan, produk, pelanggan
- **Produk**: CRUD produk, kategori, varian
- **Pesanan**: Kelola pesanan, status pembayaran
- **Custom Order**: Review desain, approve/reject
- **Chat**: Balas chat pelanggan
- **Laporan**: Export data penjualan

### Access Control
- Admin: Full access
- User: Limited access (hanya lihat data sendiri)

## 🔧 Development

### File Structure
```
slemn24_web/
├── app/
│   ├── Http/Controllers/
│   │   ├── C_Dashboard.php
│   │   ├── C_Produk.php
│   │   ├── C_Kategori.php
│   │   └── Api/
│   │       ├── ApiAuthController.php
│   │       ├── ApiProdukController.php
│   │       └── ...
│   ├── Models/
│   │   ├── M_User.php
│   │   ├── M_Produk.php
│   │   └── ...
│   └── ...
├── resources/views/
│   ├── layout/
│   ├── V_dashboard.blade.php
│   ├── V_produk_*.blade.php
│   └── ...
├── routes/
│   ├── web.php
│   └── api.php
└── database/
    ├── migrations/
    └── seeders/
```

### Key Features
- **Responsive Design**: Tailwind CSS
- **Dark Mode**: Alpine.js
- **File Upload**: Storage dengan validasi
- **Pagination**: Laravel pagination
- **Validation**: Form validation
- **API**: RESTful API dengan Sanctum

## 🚀 Deployment

### Production Setup
1. Set `APP_ENV=production`
2. Set `APP_DEBUG=false`
3. Configure database production
4. Set up SSL certificate
5. Configure web server (Nginx/Apache)

### Environment Variables
```env
APP_NAME="Slemn24 Apparel"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=your_db_host
DB_DATABASE=slemn24
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password

MIDTRANS_SERVER_KEY=your_production_key
MIDTRANS_CLIENT_KEY=your_production_key
MIDTRANS_IS_PRODUCTION=true
```

## 📝 Notes

- Sistem sudah siap untuk production
- Database schema sudah sesuai dengan requirements
- API endpoints sudah lengkap untuk Flutter integration
- Admin panel sudah responsive dan user-friendly
- Chat system sudah terintegrasi
- Payment gateway sudah siap (Midtrans)

## 🤝 Support

Untuk pertanyaan atau bantuan, silakan hubungi tim development.









