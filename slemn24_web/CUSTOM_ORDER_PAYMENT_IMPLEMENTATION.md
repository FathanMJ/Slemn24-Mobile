# Implementasi Alur Pembayaran Custom Order (End to End)

## ✅ Yang Telah Diimplementasikan

### 1. Database & Models
- ✅ Model `M_CustomOrder` dengan field: `total_final`, `dp`, `status_pembayaran`, `status_produksi`
- ✅ Model `M_PembayaranHistory` dengan field: `custom_order_id`, `tipe` (DP/Pelunasan/Full)
- ✅ Helper methods di model untuk perhitungan pembayaran

### 2. API Endpoints

#### A. Admin: Update Harga Final
**Endpoint:** `PUT /api/custom-order/{id}/final-price`

**Request:**
```json
{
  "total_final": 750000,
  "dp_minimal": 200000  // Optional, default 200k
}
```

**Response:**
```json
{
  "success": true,
  "message": "Harga final berhasil diupdate...",
  "data": {
    "custom_order": {...},
    "total_final": 750000,
    "dp": 375000,
    "sisa_pelunasan": 375000
  }
}
```

**Logic:**
- Admin set `total_final` setelah cek desain
- Sistem hitung DP: 50% atau minimal (default 200k)
- Update `status_pembayaran` = `menunggu_dp`
- Update `status_produksi` = `menunggu_dp`

---

#### B. Pelanggan: Bayar DP
**Endpoint:** `POST /api/custom-order/{id}/pay-dp`

**Response:**
```json
{
  "success": true,
  "data": {
    "snap_token": "...",
    "snap_redirect_url": "...",
    "amount": 375000,
    "type": "DP",
    "order_id": "CUSTOM-DP-1-1234567890",
    "environment": "sandbox"
  }
}
```

**Logic:**
- Validasi status = `menunggu_dp`
- Generate Midtrans Snap Token
- Simpan ke `pembayaran_history` dengan `tipe = DP`, `status = pending`
- Order ID format: `CUSTOM-DP-{custom_order_id}-{timestamp}`

---

#### C. Pelanggan: Bayar Pelunasan
**Endpoint:** `POST /api/custom-order/{id}/pay-remaining`

**Response:**
```json
{
  "success": true,
  "data": {
    "snap_token": "...",
    "snap_redirect_url": "...",
    "amount": 375000,
    "type": "Pelunasan",
    "remaining": 375000,
    "order_id": "CUSTOM-PELUNASAN-1-1234567890",
    "environment": "sandbox"
  }
}
```

**Logic:**
- Validasi status = `menunggu_pelunasan`
- Hitung sisa pelunasan = `total_final - total_paid`
- Generate Midtrans Snap Token
- Simpan ke `pembayaran_history` dengan `tipe = Pelunasan`, `status = pending`
- Order ID format: `CUSTOM-PELUNASAN-{custom_order_id}-{timestamp}`

---

#### D. Get Payment Status
**Endpoint:** `GET /api/custom-order/{id}/payment-status`

**Response:**
```json
{
  "success": true,
  "data": {
    "custom_order_id": 1,
    "total_final": 750000,
    "dp": 375000,
    "total_paid": 375000,
    "remaining": 375000,
    "status_pembayaran": "dp_terbayar",
    "status_produksi": "desain_disetujui",
    "payment_history": [...]
  }
}
```

---

#### E. Admin: Update Production Status
**Endpoint:** `PUT /api/custom-order/{id}/production-status`

**Request:**
```json
{
  "status_produksi": "proses_produksi"
}
```

**Valid Status:**
- `menunggu_dp`
- `desain_disetujui`
- `proses_produksi`
- `finishing`
- `siap_dikirim`
- `selesai`

**Validasi:**
- Tidak bisa mulai produksi jika DP belum dibayar
- Tidak bisa `siap_dikirim` jika belum lunas
- Otomatis update `status_pembayaran` ke `menunggu_pelunasan` saat status = `siap_dikirim`

---

#### F. Midtrans Payment Notification
**Endpoint:** `POST /api/payment/custom-order/notification`

**Logic:**
1. Verify signature Midtrans
2. Parse order_id untuk dapatkan `custom_order_id`
   - Format: `CUSTOM-DP-{id}-{timestamp}` atau `CUSTOM-PELUNASAN-{id}-{timestamp}`
3. Update `pembayaran_history` dengan status dari Midtrans
4. Update `custom_order`:
   - **DP berhasil:** `status_pembayaran = dp_terbayar`, `status_produksi = desain_disetujui`
   - **Pelunasan berhasil:** `status_pembayaran = lunas`, `status_produksi = siap_dikirim`
   - **Pembayaran gagal:** Kembalikan status jika belum ada pembayaran berhasil

---

## 📊 Alur Status Pembayaran

```
pending → menunggu_dp → dp_terbayar → menunggu_pelunasan → lunas
```

## 📊 Alur Status Produksi

```
menunggu_dp → desain_disetujui → proses_produksi → finishing → siap_dikirim → selesai
```

## 🔄 Flow Lengkap

1. **Pelanggan buat custom order**
   - Status: `menunggu_konfirmasi`
   - Upload desain

2. **Admin cek desain & set harga final**
   - `PUT /api/custom-order/{id}/final-price`
   - Status: `menunggu_dp`

3. **Pelanggan bayar DP**
   - `POST /api/custom-order/{id}/pay-dp`
   - Midtrans Snap Token
   - Setelah berhasil: `status_pembayaran = dp_terbayar`

4. **Admin mulai produksi**
   - `PUT /api/custom-order/{id}/production-status`
   - Status: `desain_disetujui` → `proses_produksi` → `finishing` → `siap_dikirim`
   - Saat `siap_dikirim`: `status_pembayaran = menunggu_pelunasan`

5. **Pelanggan bayar pelunasan**
   - `POST /api/custom-order/{id}/pay-remaining`
   - Midtrans Snap Token
   - Setelah berhasil: `status_pembayaran = lunas`, `status_produksi = siap_dikirim`

6. **Admin kirim barang**
   - Input resi & kurir
   - Status: `selesai`

---

## 🛠️ Helper Methods di Model

### M_CustomOrder

```php
// Hitung total yang sudah dibayar
$customOrder->total_paid

// Hitung sisa pelunasan
$customOrder->remaining_payment

// Hitung DP (50% atau minimal)
$customOrder->calculateDP($minimalDP = 200000)

// Cek status
$customOrder->isDPPaid()
$customOrder->isPaidOff()
$customOrder->canStartProduction()
$customOrder->canBeShipped()
```

---

## 📝 Catatan Penting

1. **Order ID Format untuk Midtrans:**
   - DP: `CUSTOM-DP-{custom_order_id}-{timestamp}`
   - Pelunasan: `CUSTOM-PELUNASAN-{custom_order_id}-{timestamp}`

2. **Perhitungan DP:**
   - Default: 50% dari `total_final` atau minimal 200.000
   - Admin bisa set `dp_minimal` saat update harga final

3. **Validasi Pembayaran:**
   - Tidak bisa mulai produksi tanpa DP
   - Tidak bisa kirim tanpa pelunasan

4. **Pembayaran History:**
   - Setiap pembayaran (DP & Pelunasan) dicatat terpisah
   - Field `tipe` membedakan: `DP`, `Pelunasan`, atau `Full`

5. **Midtrans Notification:**
   - Endpoint terpisah untuk custom order: `/api/payment/custom-order/notification`
   - Endpoint regular: `/api/payment/notification` (untuk pesanan biasa)

---

## 🧪 Testing Checklist

- [ ] Admin bisa set harga final
- [ ] DP dihitung dengan benar (50% atau minimal)
- [ ] Pelanggan bisa bayar DP via Midtrans
- [ ] Notification handler update status setelah DP berhasil
- [ ] Admin bisa update status produksi
- [ ] Pelanggan bisa bayar pelunasan setelah produksi selesai
- [ ] Notification handler update status setelah pelunasan berhasil
- [ ] Status tidak bisa diubah jika validasi gagal
- [ ] Payment history tercatat dengan benar

---

## 📌 Next Steps (Optional)

1. **Notifikasi:**
   - Kirim notifikasi ke pelanggan saat harga final ditentukan
   - Kirim notifikasi saat produksi selesai (ingatkan pelunasan)
   - Kirim notifikasi saat pembayaran berhasil

2. **Admin Dashboard:**
   - List custom orders dengan filter status
   - Form untuk set harga final
   - Form untuk update status produksi

3. **Pelanggan Dashboard:**
   - List custom orders dengan status
   - Tombol bayar DP / Pelunasan
   - Tracking status produksi

4. **Reporting:**
   - Laporan custom orders per periode
   - Laporan pembayaran DP vs Pelunasan
   - Laporan status produksi

