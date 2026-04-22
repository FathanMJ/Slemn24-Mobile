<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiProdukController;
use App\Http\Controllers\Api\ApiPesananController;
use App\Http\Controllers\Api\ApiCustomOrderController;
use App\Http\Controllers\Api\ApiChatController;
use App\Http\Controllers\Api\ApiMasterDataController;
use App\Http\Controllers\Api\ApiOngkirController;
use App\Http\Controllers\Api\ApiAddressController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (tidak perlu authentication)
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/register/firebase', [ApiAuthController::class, 'registerWithFirebase']);
Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/login/firebase', [ApiAuthController::class, 'loginWithFirebase']);
Route::post('/login/google', [ApiAuthController::class, 'loginWithGoogle']);

// Get produk untuk katalog (public)
Route::get('/produk', [ApiProdukController::class, 'index']);
Route::get('/produk/{id}', [ApiProdukController::class, 'show']);
Route::get('/produk/search', [ApiProdukController::class, 'search']);
Route::get('/produk/kategori/{kategori_id}', [ApiProdukController::class, 'byKategori']);

// Master data routes (public untuk katalog)
Route::get('/master-data', [ApiMasterDataController::class, 'getAll']);
Route::get('/materials', [ApiMasterDataController::class, 'getMaterials']);
Route::get('/collar-types', [ApiMasterDataController::class, 'getCollarTypes']);
Route::get('/sleeve-lengths', [ApiMasterDataController::class, 'getSleeveLengths']);
Route::get('/size-types', [ApiMasterDataController::class, 'getSizeTypes']);
Route::get('/size-details', [ApiMasterDataController::class, 'getSizeDetails']);
Route::get('/warna', [ApiMasterDataController::class, 'getWarna']);

// Raja Ongkir routes (public - tidak perlu authentication)
Route::prefix('ongkir')->group(function () {
    Route::get('/provinsi', [ApiOngkirController::class, 'getProvinces']);
    Route::get('/kota', [ApiOngkirController::class, 'getCities']);
    Route::get('/kecamatan', [ApiOngkirController::class, 'getSubdistricts']);
    Route::post('/hitung', [ApiOngkirController::class, 'calculateCost']);
});

// Test endpoint untuk debugging
Route::get('/test/produk', function() {
    $produk = \App\Models\M_Produk::with('fotos')->first();
    if (!$produk) {
        return response()->json([
            'success' => false,
            'message' => 'Tidak ada produk di database',
            'count' => \App\Models\M_Produk::count()
        ]);
    }

    return response()->json([
        'success' => true,
        'produk' => [
            'id_produk' => $produk->id_produk,
            'nama' => $produk->nama,
            'fotos_count' => $produk->fotos->count(),
            'fotos' => $produk->fotos->map(function($foto) {
                return [
                    'id' => $foto->id,
                    'produk_id' => $foto->produk_id,
                    'nama_file' => $foto->nama_file,
                ];
            })->toArray(),
        ],
        'total_produk' => \App\Models\M_Produk::count(),
        'total_fotos' => \App\Models\M_ProdukFoto::count(),
    ]);
});

// Test endpoint untuk Midtrans configuration
Route::get('/test/midtrans', function() {
    $serverKey = config('midtrans.server_key');
    $clientKey = config('midtrans.client_key');
    $isProduction = config('midtrans.is_production', false);

    return response()->json([
        'success' => true,
        'config' => [
            'has_server_key' => !empty($serverKey),
            'has_client_key' => !empty($clientKey),
            'server_key_length' => $serverKey ? strlen($serverKey) : 0,
            'client_key_length' => $clientKey ? strlen($clientKey) : 0,
            'is_production' => $isProduction,
            'base_url' => $isProduction ? 'https://api.midtrans.com' : 'https://api.sandbox.midtrans.com',
        ],
        'message' => empty($serverKey) || empty($clientKey)
            ? '⚠️ MIDTRANS_SERVER_KEY atau MIDTRANS_CLIENT_KEY belum dikonfigurasi di .env'
            : '✅ Konfigurasi Midtrans terdeteksi',
    ]);
});

// Protected routes (perlu authentication)
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', [ApiAuthController::class, 'user']);
    Route::put('/user', [ApiAuthController::class, 'update']);

    // Pesanan routes
    Route::get('/pesanan', [ApiPesananController::class, 'index']);
    Route::post('/pesanan', [ApiPesananController::class, 'store']);
    Route::get('/pesanan/{id}', [ApiPesananController::class, 'show']);
    Route::put('/pesanan/{id}/status', [ApiPesananController::class, 'updateStatus']);
    Route::post('/pesanan/{id}/bayar-pelunasan', [ApiPesananController::class, 'payRemainingBalance']);

    // Custom Order routes
    Route::post('/custom-order', [ApiCustomOrderController::class, 'store']);
    Route::get('/custom-order', [ApiCustomOrderController::class, 'index']);
    Route::get('/custom-order/{id}', [ApiCustomOrderController::class, 'show']);
    Route::put('/custom-order/{id}/status', [ApiCustomOrderController::class, 'updateStatus']);

    // Chat routes
    Route::get('/chat/rooms', [ApiChatController::class, 'getRooms']);
    Route::post('/chat/rooms', [ApiChatController::class, 'createRoom']);
    Route::get('/chat/rooms/{id}/messages', [ApiChatController::class, 'getMessages']);
    Route::post('/chat/rooms/{id}/messages', [ApiChatController::class, 'sendMessage']);
    Route::put('/chat/messages/{id}/read', [ApiChatController::class, 'markAsRead']);
    Route::put('/chat/rooms/{id}/read', [ApiChatController::class, 'markRoomAsRead']);

    // Tracking routes
    Route::get('/tracking/{resi}', [ApiPesananController::class, 'tracking']);

    // Address routes
    Route::get('/addresses', [ApiAddressController::class, 'index']);
    Route::post('/addresses', [ApiAddressController::class, 'store']);
    Route::put('/addresses/{id}', [ApiAddressController::class, 'update']);
    Route::delete('/addresses/{id}', [ApiAddressController::class, 'destroy']);
});

// Payment notification (Midtrans)
Route::post('/payment/notification', [ApiPesananController::class, 'paymentNotification']);
