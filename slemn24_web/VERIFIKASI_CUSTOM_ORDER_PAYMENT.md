# Verifikasi Alur Pembayaran Custom Order (End to End)

## ✅ Yang Sudah Ada

### 1. Database Structure
- ✅ Tabel `custom_orders` - Struktur dasar sudah ada
- ✅ Migration untuk tambah field: `2025_11_19_000002_add_payment_fields_to_custom_orders_table.php`
  - `total_final` (harga final setelah admin cek)
  - `dp` (jumlah DP yang harus dibayar)
  - `status_pembayaran` (pending, menunggu_dp, dp_terbayar, menunggu_pelunasan, lunas, gagal)
  - `status_produksi` (menunggu_dp, desain_disetujui, proses_produksi, finishing, siap_dikirim, selesai)
- ✅ Tabel `pembayaran_history` - Untuk tracking DP dan pelunasan
- ✅ Model `M_CustomOrder` - Field sudah ada di fillable

### 2. Controller
- ✅ `ApiCustomOrderController` - Basic CRUD sudah ada
- ✅ `MidtransService` - Sudah ada untuk pembayaran

## ❌ Yang Belum Ada / Perlu Diperbaiki

### 1. Model PembayaranHistory
- ❌ Belum ada model `M_PembayaranHistory`
- ❌ Belum ada relationship di model

### 2. Controller Methods
- ❌ Belum ada method `updateFinalPrice` (Admin update harga final)
- ❌ Belum ada method `payDownPayment` (Pelanggan bayar DP)
- ❌ Belum ada method `payRemaining` (Pelanggan bayar pelunasan)
- ❌ Belum ada method `getPaymentStatus` (Get status pembayaran)

### 3. Routes
- ❌ Belum ada routes untuk:
  - PUT `/api/custom-order/{id}/final-price` (Admin)
  - POST `/api/custom-order/{id}/pay-dp` (Pelanggan)
  - POST `/api/custom-order/{id}/pay-remaining` (Pelanggan)
  - GET `/api/custom-order/{id}/payment-status` (Pelanggan)

### 4. Logic Pembayaran
- ❌ Belum ada logic untuk:
  - Hitung DP (50% atau minimal tertentu)
  - Hitung sisa pelunasan
  - Validasi pembayaran DP sebelum produksi
  - Validasi pelunasan sebelum pengiriman
  - Update status otomatis setelah pembayaran

## 📋 Alur yang Harus Diimplementasikan

### A. Pelanggan Buat Custom Order ✅
- Sudah ada di `ApiCustomOrderController::store()`
- Status: `menunggu_konfirmasi`

### B. Admin Update Harga Final ❌
**Endpoint:** `PUT /api/custom-order/{id}/final-price`
**Body:**
```json
{
  "total_final": 750000,
  "dp": 375000,
  "status_pembayaran": "menunggu_dp"
}
```

### C. Pelanggan Bayar DP ❌
**Endpoint:** `POST /api/custom-order/{id}/pay-dp`
**Logic:**
1. Cek apakah status = `menunggu_dp`
2. Generate Midtrans Snap Token untuk DP
3. Return snap_token dan redirect_url

### D. Callback Midtrans untuk DP ❌
**Endpoint:** `POST /api/payment/custom-order/notification`
**Logic:**
1. Verify signature
2. Update `status_pembayaran` = `dp_terbayar`
3. Update `status_produksi` = `desain_disetujui`
4. Insert ke `pembayaran_history` dengan tipe = "DP"

### E. Produksi Dimulai ✅
- Admin update `status_produksi` = `proses_produksi`, `finishing`, `siap_dikirim`

### F. Pelanggan Bayar Pelunasan ❌
**Endpoint:** `POST /api/custom-order/{id}/pay-remaining`
**Logic:**
1. Hitung sisa: `total_final - dp`
2. Generate Midtrans Snap Token untuk pelunasan
3. Return snap_token dan redirect_url

### G. Callback Midtrans untuk Pelunasan ❌
**Logic:**
1. Verify signature
2. Update `status_pembayaran` = `lunas`
3. Update `status_produksi` = `siap_dikirim`
4. Insert ke `pembayaran_history` dengan tipe = "Pelunasan"

### H. Pengiriman ✅
- Sudah ada di sistem pengiriman biasa

## 🔧 Yang Perlu Dibuat

1. **Model M_PembayaranHistory**
2. **Update ApiCustomOrderController** dengan method:
   - `updateFinalPrice()`
   - `payDownPayment()`
   - `payRemaining()`
   - `getPaymentStatus()`
3. **Routes** untuk endpoint baru
4. **Notification handler** untuk custom order payment
5. **Helper methods** untuk:
   - Hitung DP (50% atau minimal)
   - Hitung sisa pelunasan
   - Validasi status pembayaran

## 📊 Struktur Data yang Diperlukan

### Tabel custom_orders
```sql
- total_final (decimal 12,2)
- dp (decimal 12,2)
- status_pembayaran (enum)
- status_produksi (enum)
```

### Tabel pembayaran_history
```sql
- pesanan_id (int) - bisa null untuk custom order
- custom_order_id (int) - untuk custom order
- tipe (enum: 'DP', 'Pelunasan', 'Full')
- jumlah (decimal 12,2)
- status (enum: 'pending', 'berhasil', 'gagal')
- transaksi_id (varchar 100)
- keterangan (text)
```

## ⚠️ Catatan Penting

1. **Custom Order tidak langsung ke tabel pesanan**
   - Custom order punya `order_item_id` yang link ke `order_items`
   - `order_items` link ke `pesanan`
   - Jadi custom order bisa di-track via `order_item.pesanan`

2. **Pembayaran History perlu field custom_order_id**
   - Atau bisa pakai `pesanan_id` dari `order_item.pesanan`

3. **Status Pembayaran di custom_orders**
   - `pending` - Belum ada harga final
   - `menunggu_dp` - Admin sudah set harga, menunggu DP
   - `dp_terbayar` - DP sudah dibayar, produksi bisa dimulai
   - `menunggu_pelunasan` - Produksi selesai, menunggu pelunasan
   - `lunas` - Sudah lunas, siap dikirim
   - `gagal` - Pembayaran gagal
