# Setup Raja Ongkir di Laravel

## 📋 Checklist Setup

### 1. Install Package
```bash
composer require kavist/rajaongkir
```

### 2. Konfigurasi .env
Tambahkan di file `.env`:
```env
RAJAONGKIR_API_KEY=your_api_key_here
RAJAONGKIR_ACCOUNT_TYPE=starter
```

**Catatan:**
- Dapatkan API key di: https://rajaongkir.com/akun/panel
- `RAJAONGKIR_ACCOUNT_TYPE` bisa: `starter`, `basic`, atau `pro`

### 3. Publish Config (Optional)
```bash
php artisan vendor:publish --provider="Kavist\RajaOngkir\RajaOngkirServiceProvider"
```

### 4. Verifikasi Setup
Setelah install, test endpoint:
```bash
# Get Provinsi
curl http://localhost:8000/api/ongkir/provinsi

# Get Kota
curl http://localhost:8000/api/ongkir/kota?provinsi_id=9

# Hitung Ongkir
curl -X POST http://localhost:8000/api/ongkir/hitung \
  -H "Content-Type: application/json" \
  -d '{
    "origin": "128",
    "destination": "501",
    "weight": 1200,
    "courier": "jne"
  }'
```

## ✅ Yang Sudah Dibuat

1. ✅ **Model**: `app/Models/M_Ongkir.php`
2. ✅ **Migration**: `database/migrations/2025_11_19_000001_create_ongkir_table.php`
3. ✅ **Controller**: `app/Http/Controllers/Api/ApiOngkirController.php`
4. ✅ **Routes**: Sudah ditambahkan di `routes/api.php`
5. ✅ **Update PesananController**: Sudah handle create ongkir dari data Flutter

## 🔌 Endpoint API yang Tersedia

### Public Routes (Tidak Perlu Auth)

1. **GET /api/ongkir/provinsi**
   - Mendapatkan semua provinsi

2. **GET /api/ongkir/kota?provinsi_id=X**
   - Mendapatkan kota berdasarkan provinsi
   - Jika tidak ada `provinsi_id`, return semua kota

3. **GET /api/ongkir/kecamatan?kota_id=X**
   - Mendapatkan kecamatan berdasarkan kota

4. **POST /api/ongkir/hitung**
   - Menghitung ongkir
   - Body:
     ```json
     {
       "origin": "128",
       "destination": "501",
       "weight": 1200,
       "courier": "jne"
     }
     ```

## 📦 Data yang Diterima dari Flutter

Saat create pesanan, Flutter bisa mengirim:

**Opsi 1: Pakai ongkir_id (jika sudah ada)**
```json
{
  "ongkir_id": 1
}
```

**Opsi 2: Kirim data ongkir langsung (akan dibuat record baru)**
```json
{
  "kurir_pengiriman": "JNE",
  "layanan_pengiriman": "REG",
  "harga_ongkir": 30000,
  "estimasi_pengiriman": "2-3 hari"
}
```

## 🔍 Testing

### Test dengan Postman atau cURL

1. **Get Provinsi:**
```bash
curl http://localhost:8000/api/ongkir/provinsi
```

2. **Get Kota:**
```bash
curl "http://localhost:8000/api/ongkir/kota?provinsi_id=9"
```

3. **Hitung Ongkir:**
```bash
curl -X POST http://localhost:8000/api/ongkir/hitung \
  -H "Content-Type: application/json" \
  -d '{
    "origin": "128",
    "destination": "501",
    "weight": 1200,
    "courier": "jne"
  }'
```

## ⚠️ Troubleshooting

### Error: "Package rajaongkir belum terinstall"
- Jalankan: `composer require kavist/rajaongkir`
- Pastikan package sudah terinstall dengan: `composer show kavist/rajaongkir`

### Error: "Invalid API Key"
- Pastikan `RAJAONGKIR_API_KEY` sudah diisi di `.env`
- Pastikan tidak ada spasi di awal/akhir API key
- Cek apakah API key masih aktif di panel Raja Ongkir

### Error: "Forbidden" atau "403"
- Pastikan `RAJAONGKIR_ACCOUNT_TYPE` sesuai dengan paket Anda
- Starter: jne, pos, tiki
- Basic: lebih banyak kurir
- Pro: semua kurir

## 📚 Referensi

- [Package kavist/rajaongkir](https://github.com/kavist/rajaongkir)
- [Dokumentasi Raja Ongkir](https://rajaongkir.com/dokumentasi)
- [Panel Akun Raja Ongkir](https://rajaongkir.com/akun/panel)

