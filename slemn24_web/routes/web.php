<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\C_Produk;
use App\Http\Controllers\C_Auth;
use App\Http\Controllers\C_Dashboard;
use App\Http\Controllers\C_Kategori;
use App\Http\Controllers\C_Pembayaran;
use App\Http\Controllers\C_Pesanan;
use App\Http\Controllers\C_CustomOrder;
use App\Http\Controllers\C_Diskon;
use App\Http\Controllers\C_Chat;
use App\Http\Controllers\C_UserAdmin;
use App\Http\Controllers\C_Laporan;
use App\Http\Controllers\C_Pengaturan;
use App\Http\Controllers\C_PelangganAdmin;
use App\Http\Controllers\C_Material;
use App\Http\Controllers\C_PanjangLengan;
use App\Http\Controllers\C_CollarType;
use App\Http\Controllers\C_JenisUkuran;
use App\Http\Controllers\C_UkuranDetail;
use App\Http\Controllers\C_Warna;

// Route untuk autentikasi
Route::get('/login', [C_Auth::class, 'showLogin'])->name('login');
Route::post('/login', [C_Auth::class, 'login']);
Route::get('/register', [C_Auth::class, 'showRegister'])->name('register');
Route::post('/register', [C_Auth::class, 'register']);
Route::post('/logout', [C_Auth::class, 'logout'])->name('logout');

// Route untuk halaman utama (dashboard)
Route::get('/', [C_Dashboard::class, 'index'])->name('home');

// Route yang memerlukan autentikasi
Route::middleware(['auth'])->group(function () {
    // Route resource CRUD utama
    Route::resource('produk', C_Produk::class);
    Route::resource('kategori', C_Kategori::class);
    Route::resource('pembayaran', C_Pembayaran::class)->only(['index', 'show']);

    // TAMBAHAN: Route untuk menghapus foto individual
    Route::delete('/produk/foto/{id}', [C_Produk::class, 'destroyFoto'])->name('produk.destroyFoto');
    
    // Route untuk update status pembayaran
    Route::put('/pembayaran/{id}/status', [C_Pembayaran::class, 'updateStatus'])->name('pembayaran.update-status');

    // Pesanan
    Route::get('/pesanan', [C_Pesanan::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{id}', [C_Pesanan::class, 'show'])->name('pesanan.show');
    Route::post('/pesanan/{id}/status', [C_Pesanan::class, 'updateStatus'])->name('pesanan.update-status');
    Route::post('/pesanan/{id}/pengiriman', [C_Pesanan::class, 'inputPengiriman'])->name('pesanan.input-pengiriman');
    // Custom Order
    Route::get('/custom', [C_CustomOrder::class, 'index'])->name('custom.index');
    Route::get('/custom/{id}', [C_CustomOrder::class, 'show'])->name('custom.show');
    Route::post('/custom/{id}/status', [C_CustomOrder::class, 'updateStatus'])->name('custom.update-status');
    // Pelanggan
    Route::get('/pelanggan', [C_PelangganAdmin::class, 'index'])->name('pelanggan.index');
    Route::get('/pelanggan/{id}', [C_PelangganAdmin::class, 'show'])->name('pelanggan.show');
    // Diskon
    Route::resource('diskon', C_Diskon::class);
    // Master Data (Atribut Produk)
    Route::resource('material', C_Material::class)->except(['show']);
    Route::resource('lengan', C_PanjangLengan::class)->except(['show']);
    Route::resource('collar', C_CollarType::class)->except(['show']);
    Route::resource('jenis-ukuran', C_JenisUkuran::class)->except(['show']);
    Route::resource('ukuran-detail', C_UkuranDetail::class)->except(['show']);
    Route::resource('warna', C_Warna::class)->except(['show']);
    // Chat
    Route::get('/chat', [C_Chat::class, 'index'])->name('chat.index');
    Route::get('/chat/{id}', [C_Chat::class, 'show'])->name('chat.show');
    Route::post('/chat/{id}/message', [C_Chat::class, 'send'])->name('chat.send');
    // Laporan
    Route::get('/laporan', [C_Laporan::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [C_Laporan::class, 'exportCsv'])->name('laporan.export');
    // Users
    Route::resource('users', C_UserAdmin::class)->except(['show']);
    // Pengaturan
    Route::get('/pengaturan', [C_Pengaturan::class, 'index'])->name('pengaturan.index');
    Route::post('/pengaturan', [C_Pengaturan::class, 'update'])->name('pengaturan.update');
});

// Route untuk Midtrans notification (tidak perlu auth)
Route::post('/payment/notification', [C_Pembayaran::class, 'handleNotification']);
