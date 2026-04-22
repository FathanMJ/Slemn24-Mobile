# 📋 Laporan Verifikasi Alur Pembayaran Custom Order

## ✅ YANG SUDAH ADA

### 1. Database Structure
- ✅ Tabel `custom_orders` - Struktur dasar ada
- ✅ Migration `2025_11_19_000002_add_payment_fields_to_custom_orders_table.php`
  - Field: `total_final`, `dp`, `status_pembayaran`, `status_produksi`
- ✅ Tabel `pembayaran_history` - Untuk tracking pembayaran
- ✅ Migration `2025_11_19_000003_add_fields_to_pembayaran_history_table.php`
  - Field: `custom_order_id`, `tipe` (DP/Pelunasan/Full)

### 2. Models
- ✅ `M_CustomOrder` - Field sudah ada di fillable
- ✅ `M_PembayaranHistory` - Model sudah dibuat

### 3. Controller Basic
- ✅ `ApiCustomOrderController` - CRUD dasar ada
- ✅ `MidtransService` - Service pembayaran ada

## ❌ YANG BELUM ADA / PERLU DITAMBAHKAN

### 1. Controller Methods ❌
**File:** `app/Http/Controllers/Api/ApiCustomOrderController.php`

Method yang belum ada:
- ❌ `updateFinalPrice()` - Admin update harga final
- ❌ `payDownPayment()` - Pelanggan bayar DP
- ❌ `payRemaining()` - Pelanggan bayar pelunasan
- ❌ `getPaymentStatus()` - Get status pembayaran

### 2. Routes ❌
**File:** `routes/api.php`

Routes yang belum ada:
- ❌ `PUT /api/custom-order/{id}/final-price` (Admin)
- ❌ `POST /api/custom-order/{id}/pay-dp` (Pelanggan)
- ❌ `POST /api/custom-order/{id}/pay-remaining` (Pelanggan)
- ❌ `GET /api/custom-order/{id}/payment-status` (Pelanggan)

### 3. Notification Handler ❌
**File:** `app/Http/Controllers/Api/ApiCustomOrderController.php` atau `ApiPesananController.php`

Handler untuk custom order payment callback belum ada:
- ❌ `customOrderPaymentNotification()` - Handle callback Midtrans untuk custom order

### 4. Relationship di Model ❌
**File:** `app/Models/M_CustomOrder.php`

Relationship yang belum ada:
- ❌ `pembayaranHistory()` - Relasi ke pembayaran_history

## 📊 ALUR YANG HARUS DIIMPLEMENTASIKAN

### A. Pelanggan Buat Custom Order ✅
- **Status:** Sudah ada
- **Endpoint:** `POST /api/custom-order`
- **Status awal:** `menunggu_konfirmasi`, `status_pembayaran: pending`

### B. Admin Update Harga Final ❌
- **Endpoint:** `PUT /api/custom-order/{id}/final-price`
- **Body:**
  ```json
  {
    "total_final": 750000,
    "dp": 375000,
    "status_pembayaran": "menunggu_dp"
  }
  ```
- **Logic:**
  - Update `total_final`
  - Update `dp` (50% atau minimal tertentu)
  - Update `status_pembayaran` = `menunggu_dp`
  - Update `status_produksi` = `menunggu_dp`

### C. Pelanggan Bayar DP ❌
- **Endpoint:** `POST /api/custom-order/{id}/pay-dp`
- **Logic:**
  1. Validasi: `status_pembayaran` harus `menunggu_dp`
  2. Generate Midtrans Snap Token untuk DP
  3. Return `snap_token` dan `redirect_url`
- **Response:**
  ```json
  {
    "success": true,
    "data": {
      "snap_token": "...",
      "snap_redirect_url": "...",
      "amount": 375000,
      "type": "DP"
    }
  }
  ```

### D. Callback Midtrans untuk DP ❌
- **Endpoint:** `POST /api/payment/custom-order/notification`
- **Logic:**
  1. Verify signature Midtrans
  2. Cari custom_order berdasarkan order_id
  3. Jika berhasil:
     - Update `status_pembayaran` = `dp_terbayar`
     - Update `status_produksi` = `desain_disetujui`
     - Insert ke `pembayaran_history` dengan `tipe = "DP"`
  4. Return response ke Midtrans

### E. Produksi Dimulai ✅
- **Status:** Admin bisa update via `PUT /api/custom-order/{id}/status`
- **Status produksi:** `proses_produksi` → `finishing` → `siap_dikirim`

### F. Pelanggan Bayar Pelunasan ❌
- **Endpoint:** `POST /api/custom-order/{id}/pay-remaining`
- **Logic:**
  1. Validasi: `status_pembayaran` harus `dp_terbayar`
  2. Hitung sisa: `total_final - dp`
  3. Generate Midtrans Snap Token untuk pelunasan
  4. Return `snap_token` dan `redirect_url`
- **Response:**
  ```json
  {
    "success": true,
    "data": {
      "snap_token": "...",
      "snap_redirect_url": "...",
      "amount": 375000,
      "type": "Pelunasan",
      "remaining": 375000
    }
  }
  ```

### G. Callback Midtrans untuk Pelunasan ❌
- **Endpoint:** `POST /api/payment/custom-order/notification`
- **Logic:**
  1. Verify signature Midtrans
  2. Cari custom_order berdasarkan order_id
  3. Jika berhasil:
     - Update `status_pembayaran` = `lunas`
     - Update `status_produksi` = `siap_dikirim`
     - Insert ke `pembayaran_history` dengan `tipe = "Pelunasan"`
  4. Return response ke Midtrans

### H. Pengiriman ✅
- **Status:** Sudah ada di sistem pengiriman biasa

## 🔧 YANG PERLU DIBUAT

### 1. Update ApiCustomOrderController
Tambahkan method:
- `updateFinalPrice(Request $request, $id)`
- `payDownPayment(Request $request, $id)`
- `payRemaining(Request $request, $id)`
- `getPaymentStatus($id)`
- `paymentNotification(Request $request)` - Handle callback

### 2. Update Routes
Tambahkan di `routes/api.php`:
```php
// Custom Order Payment routes
Route::put('/custom-order/{id}/final-price', [ApiCustomOrderController::class, 'updateFinalPrice']);
Route::post('/custom-order/{id}/pay-dp', [ApiCustomOrderController::class, 'payDownPayment']);
Route::post('/custom-order/{id}/pay-remaining', [ApiCustomOrderController::class, 'payRemaining']);
Route::get('/custom-order/{id}/payment-status', [ApiCustomOrderController::class, 'getPaymentStatus']);

// Payment notification untuk custom order
Route::post('/payment/custom-order/notification', [ApiCustomOrderController::class, 'paymentNotification']);
```

### 3. Update Model M_CustomOrder
Tambahkan relationship:
```php
public function pembayaranHistory()
{
    return $this->hasMany(M_PembayaranHistory::class, 'custom_order_id', 'id_custom_order');
}
```

### 4. Helper Methods
Tambahkan di controller:
- `calculateDP($totalFinal)` - Hitung DP (50% atau minimal)
- `calculateRemaining($customOrder)` - Hitung sisa pelunasan
- `validatePaymentStatus($customOrder, $requiredStatus)` - Validasi status

## 📝 CHECKLIST IMPLEMENTASI

- [ ] Jalankan migration untuk `pembayaran_history`
- [ ] Update Model `M_CustomOrder` dengan relationship
- [ ] Tambahkan method `updateFinalPrice()` di controller
- [ ] Tambahkan method `payDownPayment()` di controller
- [ ] Tambahkan method `payRemaining()` di controller
- [ ] Tambahkan method `getPaymentStatus()` di controller
- [ ] Tambahkan method `paymentNotification()` di controller
- [ ] Tambahkan routes untuk endpoint baru
- [ ] Test alur pembayaran DP
- [ ] Test alur pembayaran pelunasan
- [ ] Test notification callback

## ⚠️ CATATAN PENTING

1. **Order ID untuk Midtrans:**
   - Format: `CUSTOM-{id_custom_order}-{timestamp}`
   - Contoh: `CUSTOM-1010-1699123456`

2. **Validasi Status:**
   - DP hanya bisa dibayar jika `status_pembayaran = menunggu_dp`
   - Pelunasan hanya bisa dibayar jika `status_pembayaran = dp_terbayar`

3. **Pembayaran History:**
   - Setiap pembayaran (DP/Pelunasan) harus dicatat di `pembayaran_history`
   - Field `tipe` harus diisi: "DP" atau "Pelunasan"

4. **Status Produksi:**
   - Setelah DP terbayar: `status_produksi = desain_disetujui`
   - Setelah pelunasan: `status_produksi = siap_dikirim`

