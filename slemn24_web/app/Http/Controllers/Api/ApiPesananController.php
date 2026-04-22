<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_Pesanan;
use App\Models\M_OrderItem;
use App\Models\M_Pelanggan;
use App\Models\M_Pembayaran;
use App\Models\M_Pengiriman;
use App\Models\M_VarianProduk;
use App\Models\M_Ongkir;
use App\Models\M_Diskon;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ApiPesananController extends Controller
{
    /**
     * @var \App\Services\MidtransService
     */
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Get user's pesanan
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        $pesanans = M_Pesanan::with(['orderItems.varian.produk', 'pembayaran', 'pengiriman'])
            ->where('pelanggan_id', $pelanggan->id_pelanggan)
            ->orderBy('dibuat_pada', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $pesanans
        ]);
    }

    /**
     * Create new pesanan
     */
    public function store(Request $request)
    {
        $validator = \Validator::make($request->all(), [
            'items' => 'required|array',
            'items.*.varian_id' => 'required|exists:varian_produk,id_varian',
            'items.*.jumlah' => 'required|integer|min:1',
            'alamat_pengiriman' => 'required|string',
            'metode_pembayaran' => 'required|in:midtrans,cod',
            'tipe_pembayaran' => 'nullable|in:penuh,dp', // 'penuh' atau 'dp'
            'ongkir_id' => 'nullable|exists:ongkir,id_ongkir',
            'diskon_id' => 'nullable|exists:diskon,id_diskon',
            // Data ongkir dari Raja Ongkir (jika tidak pakai ongkir_id)
            'kurir_pengiriman' => 'nullable|string',
            'layanan_pengiriman' => 'nullable|string',
            'harga_ongkir' => 'nullable|numeric|min:0',
            'estimasi_pengiriman' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        DB::beginTransaction();
        try {
            // Calculate total
            $subtotal = 0;
            $itemDetails = [];
            foreach ($request->items as $item) {
                $varian = M_VarianProduk::with(['produk', 'ukuranDetail'])->find($item['varian_id']);
                if (!$varian) {
                    throw new \Exception('Varian produk tidak ditemukan: ' . $item['varian_id']);
                }
                
                $harga = (float) ($varian->produk->harga_dasar ?? 0) + (float) ($varian->harga_tambahan ?? 0);
                $jumlah = (int) ($item['jumlah'] ?? 1);
                $subtotal += $harga * $jumlah;

                // Build product name - ensure it's valid and not empty
                $productName = trim(($varian->produk->nama ?? 'Produk') . ' ' . ($varian->ukuranDetail->nama ?? ''));
                if (empty($productName) || strlen($productName) < 1) {
                    $productName = 'Produk';
                }
                // Remove special characters that might cause issues
                $productName = preg_replace('/[^\w\s\-]/', '', $productName);
                $productName = trim($productName);
                if (empty($productName)) {
                    $productName = 'Produk';
                }
                // Limit to 50 characters as per Midtrans requirement
                $productName = Str::limit($productName, 50);

                $itemDetails[] = [
                    'id' => (string) $varian->id_varian,
                    'price' => (int) round($harga), // Ensure integer
                    'quantity' => $jumlah,
                    'name' => $productName,
                ];
            }

            // Handle ongkir - bisa dari ongkir_id atau data langsung dari Raja Ongkir
            $ongkir = 0;
            $ongkirId = $request->ongkir_id;
            
            // Jika ada data ongkir dari Raja Ongkir, buat record baru
            if (!$ongkirId && $request->has('kurir_pengiriman') && $request->has('layanan_pengiriman')) {
                $ongkirData = M_Ongkir::create([
                    'kurir' => $request->kurir_pengiriman,
                    'layanan' => $request->layanan_pengiriman,
                    'harga' => $request->harga_ongkir ?? 0,
                    'estimasi' => $request->estimasi_pengiriman,
                ]);
                $ongkirId = $ongkirData->id_ongkir;
                $ongkir = $ongkirData->harga;
            } elseif ($ongkirId) {
                // Jika pakai ongkir_id yang sudah ada
                $ongkirData = M_Ongkir::find($ongkirId);
                if ($ongkirData) {
                    $ongkir = $ongkirData->harga;
                }
            }

            // Get diskon
            $diskon = 0;
            if ($request->diskon_id) {
                $diskonData = M_Diskon::find($request->diskon_id);
                $diskon = ($subtotal * $diskonData->persen) / 100;
            }

            $total = $subtotal + $ongkir - $diskon;

            if ($ongkir > 0) {
                $itemDetails[] = [
                    'id' => 'ONGKIR',
                    'price' => (int) round($ongkir), // Ensure integer
                    'quantity' => 1,
                    'name' => 'Ongkos Kirim',
                ];
            }

            if ($diskon > 0) {
                $itemDetails[] = [
                    'id' => 'DISKON',
                    'price' => -1 * (int) round($diskon), // Ensure integer, negative for discount
                    'quantity' => 1,
                    'name' => 'Diskon',
                ];
            }
            
            // Validate item_details is not empty
            if (empty($itemDetails)) {
                throw new \Exception('Item details tidak boleh kosong');
            }

            // Create pesanan
            $pesanan = M_Pesanan::create([
                'pelanggan_id' => $pelanggan->id_pelanggan,
                'ongkir_id' => $ongkirId,
                'diskon_id' => $request->diskon_id,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => 'pending',
                'total' => $total,
                'alamat_pengiriman' => $request->alamat_pengiriman,
                'catatan' => $request->notes,
            ]);

            // Create order items
            foreach ($request->items as $item) {
                $varian = M_VarianProduk::find($item['varian_id']);
                $harga = 0;
                if ($varian && $varian->produk) {
                    $harga = ($varian->produk->harga_dasar ?? 0) + ($varian->harga_tambahan ?? 0);
                } else {
                    // Fallback jika varian atau produk tidak ditemukan, meskipun sudah divalidasi
                    Log::warning('Varian atau Produk tidak ditemukan saat membuat order item', [
                        'varian_id' => $item['varian_id']
                    ]);
                }

                M_OrderItem::create([
                    'pesanan_id' => $pesanan->id_pesanan,
                    'varian_id' => $item['varian_id'],
                    'jumlah' => $item['jumlah'],
                    'harga' => $harga,
                ]);
            }

            // Tentukan jumlah yang akan dibayar sekarang
            $tipePembayaran = $request->input('tipe_pembayaran', 'penuh');
            $jumlahBayar = $total;
            $isDp = false;

            if ($tipePembayaran === 'dp' && $request->metode_pembayaran === 'midtrans') {
                $jumlahBayar = $total * 0.5; // DP 50%
                $isDp = true;
            }

            // Create pembayaran record
            $pembayaran = M_Pembayaran::create([
                'pesanan_id' => $pesanan->id_pesanan,
                'metode' => $request->metode_pembayaran,
                'status' => 'pending',
                'jumlah' => $jumlahBayar,
                'tipe' => $isDp ? 'dp' : 'penuh',
            ]);

            $snapPayload = null;
            if ($request->metode_pembayaran === 'midtrans') {
                Log::info('Creating Midtrans payment', [
                    'order_id' => $pesanan->id_pesanan,
                    'payment_amount' => $jumlahBayar,
                    'payment_type' => $pembayaran->tipe,
                ]);
                
                // Sesuaikan itemDetails untuk Midtrans jika DP
                $midtransItemDetails = $itemDetails;
                if ($isDp) {
                    $midtransItemDetails = [['id' => 'DP-' . $pesanan->id_pesanan, 'price' => (int) round($jumlahBayar), 'quantity' => 1, 'name' => 'DP Pesanan #' . $pesanan->id_pesanan]];
                }

                $midtransPayload = $this->buildMidtransPayload($pesanan, $pelanggan, $request->alamat_pengiriman, $midtransItemDetails, $jumlahBayar, $pembayaran->id_pembayaran);
                $snapPayload = $this->midtransService->createSnapToken($midtransPayload);

                if (!$snapPayload || empty($snapPayload['token'])) {
                    Log::error('Midtrans snap token creation failed', [
                        'snap_payload' => $snapPayload,
                        'has_token' => isset($snapPayload['token']),
                    ]);
                    throw new \RuntimeException('Gagal membuat pembayaran Midtrans. Pastikan MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY sudah dikonfigurasi di .env');
                }
                
                $pembayaran->update(['transaksi_id' => $midtransPayload['transaction_details']['order_id']]);
                Log::info('Midtrans snap token created', [
                    'has_token' => !empty($snapPayload['token']),
                    'has_redirect_url' => !empty($snapPayload['redirect_url']),
                ]);
            }

            DB::commit();

            // Build redirect URL if not provided by Midtrans
            $snapRedirectUrl = null;
            if ($snapPayload) {
                $snapRedirectUrl = $snapPayload['redirect_url'] ?? null;
                if (!$snapRedirectUrl && isset($snapPayload['token'])) {
                    $environment = $this->midtransService->isProduction() ? 'production' : 'sandbox';
                    $baseUrl = $environment === 'production' 
                        ? 'https://app.midtrans.com' 
                        : 'https://app.sandbox.midtrans.com';
                    $snapRedirectUrl = $baseUrl . '/snap/v2/vtweb/' . $snapPayload['token'];
                    Log::info('Midtrans: Generated redirect URL from token', [
                        'redirect_url' => $snapRedirectUrl,
                        'environment' => $environment,
                    ]);
                }
            }

            Log::info('Returning order response', [
                'has_snap_payload' => !empty($snapPayload),
                'has_redirect_url' => !empty($snapRedirectUrl),
                'payment_method' => $request->metode_pembayaran,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pesanan created successfully',
                'data' => [
                    'pesanan' => $pesanan->load(['orderItems.varian.produk', 'pembayaran']),
                    'payment' => [
                        'method' => $request->metode_pembayaran,
                        'status' => $pembayaran->status,
                        'snap_token' => $snapPayload['token'] ?? null,
                        'snap_redirect_url' => $snapRedirectUrl,
                        'client_key' => $snapPayload ? $this->midtransService->getClientKey() : null,
                        'environment' => $snapPayload ? ($this->midtransService->isProduction() ? 'production' : 'sandbox') : null,
                    ],
                ],
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to create pesanan', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payment_method' => $request->metode_pembayaran ?? 'unknown',
            ]);

            // Check if error is related to Midtrans
            $errorMessage = $e->getMessage();
            if (strpos($errorMessage, 'Midtrans') !== false || strpos($errorMessage, 'MIDTRANS') !== false) {
                $errorMessage = 'Gagal membuat pembayaran Midtrans. Pastikan MIDTRANS_SERVER_KEY dan MIDTRANS_CLIENT_KEY sudah dikonfigurasi dengan benar di file .env';
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create pesanan',
                'error' => $errorMessage
            ], 500);
        }
    }

    /**
     * Get single pesanan
     */
    public function show($id)
    {
        $pesanan = M_Pesanan::with(['orderItems.varian.produk', 'pembayaran', 'pengiriman', 'pelanggan'])
            ->find($id);

        if (!$pesanan) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pesanan
        ]);
    }

    /**
     * Create payment for the remaining balance
     */
    public function payRemainingBalance(Request $request, $id)
    {
        $pesanan = M_Pesanan::with('pembayaran')->find($id);

        if (!$pesanan) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        if ($pesanan->status_pembayaran === 'lunas') {
            return response()->json(['success' => false, 'message' => 'Pesanan sudah lunas'], 400);
        }

        $totalDibayar = $pesanan->pembayaran()->where('status', 'berhasil')->sum('jumlah');
        $sisaBayar = $pesanan->total - $totalDibayar;

        if ($sisaBayar <= 0) {
            $pesanan->update(['status_pembayaran' => 'lunas']);
            return response()->json(['success' => false, 'message' => 'Tidak ada sisa tagihan'], 400);
        }

        DB::beginTransaction();
        try {
            // Buat record pembayaran baru untuk pelunasan
            $pembayaran = M_Pembayaran::create([
                'pesanan_id' => $pesanan->id_pesanan,
                'metode' => 'midtrans',
                'status' => 'pending',
                'jumlah' => $sisaBayar,
                'tipe' => 'pelunasan',
            ]);

            $pelanggan = $pesanan->pelanggan;
            $itemDetails = [['id' => 'PELUNASAN-' . $pesanan->id_pesanan, 'price' => (int) round($sisaBayar), 'quantity' => 1, 'name' => 'Pelunasan Pesanan #' . $pesanan->id_pesanan]];

            $midtransPayload = $this->buildMidtransPayload($pesanan, $pelanggan, $pesanan->alamat_pengiriman, $itemDetails, $sisaBayar, $pembayaran->id_pembayaran);
            $snapPayload = $this->midtransService->createSnapToken($midtransPayload);

            if (!$snapPayload || empty($snapPayload['token'])) {
                throw new \RuntimeException('Gagal membuat pembayaran Midtrans untuk pelunasan.');
            }

            $pembayaran->update(['transaksi_id' => $midtransPayload['transaction_details']['order_id']]);

            DB::commit();

            $snapRedirectUrl = $snapPayload['redirect_url'] ?? null;
            if (!$snapRedirectUrl && isset($snapPayload['token'])) {
                $baseUrl = $this->midtransService->isProduction() ? 'https://app.midtrans.com' : 'https://app.sandbox.midtrans.com';
                $snapRedirectUrl = $baseUrl . '/snap/v2/vtweb/' . $snapPayload['token'];
            }

            return response()->json([
                'success' => true,
                'message' => 'Transaksi pelunasan berhasil dibuat.',
                'data' => [
                    'pesanan' => $pesanan,
                    'payment' => [
                        'method' => 'midtrans',
                        'status' => 'pending',
                        'snap_token' => $snapPayload['token'] ?? null,
                        'snap_redirect_url' => $snapRedirectUrl,
                        'client_key' => $this->midtransService->getClientKey(),
                        'environment' => $this->midtransService->isProduction() ? 'production' : 'sandbox',
                    ],
                ],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal membuat transaksi pelunasan', [
                'pesanan_id' => $id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses pelunasan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update pesanan status
     */
    public function updateStatus(Request $request, $id)
    {
        $pesanan = M_Pesanan::find($id);

        if (!$pesanan) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan not found'
            ], 404);
        }

        $validator = \Validator::make($request->all(), [
            'status' => 'required|in:pending,lunas,gagal'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $pesanan->update(['status_pembayaran' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $pesanan
        ]);
    }

    /**
     * Track pesanan
     */
    public function tracking($resi)
    {
        $pengiriman = M_Pengiriman::where('resi', $resi)->first();

        if (!$pengiriman) {
            return response()->json([
                'success' => false,
                'message' => 'Resi not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $pengiriman->load('pesanan')
        ]);
    }

    /**
     * Payment notification from Midtrans
     */
    public function paymentNotification(Request $request)
    {
        $transactionId = $request->input('order_id'); // Ini adalah transaksi_id dari Midtrans
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');
        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');

        if (!$this->midtransService->verifyNotification($transactionId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Midtrans notification rejected: invalid signature', $request->all());
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        // Cari record pembayaran berdasarkan transaksi_id dari Midtrans
        $pembayaran = M_Pembayaran::where('transaksi_id', $transactionId)->first();

        if (!$pembayaran) {
            Log::warning('Midtrans notification: payment record not found', ['transaction_id' => $transactionId]);
            return response()->json(['status' => 'error', 'message' => 'Payment record not found'], 404);
        }

        DB::beginTransaction();
        try {
            $paymentStatus = $this->mapTransactionStatus($transactionStatus, $fraudStatus);

            // Update status pembayaran
            $pembayaran->status = $paymentStatus;
            $pembayaran->save();

            $pesanan = $pembayaran->pesanan;
            $totalDibayar = $pesanan->pembayaran()->where('status', 'berhasil')->sum('jumlah');

            if ($paymentStatus === 'berhasil' && $pembayaran->tipe === 'dp') {
                $pesanan->update(['status_pembayaran' => 'dp_lunas']);
            } elseif ($paymentStatus === 'berhasil' && $totalDibayar >= $pesanan->total) {
                $pesanan->update(['status_pembayaran' => 'lunas']);
            } elseif (in_array($paymentStatus, ['gagal', 'dibatalkan'])) {
                $pesanan->update(['status_pembayaran' => 'gagal']);
            }

            DB::commit();

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Midtrans notification processing error', [
                'message' => $e->getMessage(),
                'request' => $request->all(),
            ]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Build Midtrans payload
     */
    private function buildMidtransPayload(M_Pesanan $pesanan, M_Pelanggan $pelanggan, $shippingAddress, array $itemDetails, $total, $pembayaranId)
    {
        $customerName = $pelanggan->nama ?? 'Pelanggan';
        
        // Validate and calculate total from item_details
        $calculatedTotal = 0;
        foreach ($itemDetails as $item) {
            $itemTotal = ($item['price'] ?? 0) * ($item['quantity'] ?? 0);
            $calculatedTotal += $itemTotal;
        }
        
        // Ensure gross_amount matches calculated total
        $grossAmount = (int) round($calculatedTotal);
        if (abs($grossAmount - $total) > 1) {
            Log::warning('Midtrans payload: Total mismatch', [
                'expected_total' => $total,
                'calculated_total' => $calculatedTotal,
                'gross_amount' => $grossAmount,
            ]);
            // Use calculated total to ensure consistency
            $grossAmount = (int) round($calculatedTotal);
        }
        
        // Validate customer phone (must be numeric, min 10 digits)
        $customerPhone = $pelanggan->telepon ?? '0800000000';
        $customerPhone = preg_replace('/[^0-9]/', '', $customerPhone); // Remove non-numeric
        if (strlen($customerPhone) < 10) {
            $customerPhone = '0800000000';
        }
        
        // Validate email
        $customerEmail = $pelanggan->email ?? 'customer@example.com';
        if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
            $customerEmail = 'customer@example.com';
        }
        
        // Ensure order_id is unique and valid (Midtrans requires unique order_id)
        // Use order_id with timestamp to ensure uniqueness
        $orderId = (string) $pembayaranId . '-' . time();
        // Midtrans order_id max 50 characters
        if (strlen($orderId) > 50) {
            $orderId = substr($orderId, 0, 50);
        }
        
        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => substr($customerName, 0, 50), // Max 50 chars
                'last_name' => '', // Optional but recommended
                'email' => $customerEmail,
                'phone' => $customerPhone,
                'billing_address' => [
                    'first_name' => substr($customerName, 0, 50),
                    'last_name' => '',
                    'phone' => $customerPhone,
                    'address' => substr($pelanggan->alamat ?? $shippingAddress ?? 'Jl. Raya No. 123', 0, 200),
                    'city' => 'Jakarta', // Use valid city name
                    'postal_code' => '12345', // Use valid postal code format
                    'country_code' => 'IDN',
                ],
                'shipping_address' => [
                    'first_name' => substr($customerName, 0, 50),
                    'last_name' => '',
                    'phone' => $customerPhone,
                    'address' => substr($shippingAddress ?? 'Jl. Raya No. 123', 0, 200),
                    'city' => 'Jakarta', // Use valid city name
                    'postal_code' => '12345', // Use valid postal code format
                    'country_code' => 'IDN',
                ],
            ],
            'item_details' => $itemDetails,
            // Don't specify enabled_payments - let Midtrans show all available methods
            // This allows Midtrans to show all payment methods enabled in your account
            // 'enabled_payments' => [...], // Commented out to use account defaults
            'credit_card' => [
                'secure' => config('midtrans.is_3ds', true),
            ],
            // Currency (default is IDR)
            'currency' => 'IDR',
            // Note: callbacks are handled via webhook notification, not needed in Snap payload
        ];
        
        // Validate item_details structure
        foreach ($itemDetails as $index => $item) {
            if (!isset($item['id']) || !isset($item['price']) || !isset($item['quantity']) || !isset($item['name'])) {
                Log::error('Midtrans payload: Invalid item_details structure', [
                    'item_index' => $index,
                    'item' => $item,
                ]);
                throw new \Exception('Item details tidak valid: field id, price, quantity, atau name tidak ditemukan');
            }
            
            // Ensure price and quantity are positive integers (except for discount)
            if ($item['price'] < 0 && $item['id'] !== 'DISKON') {
                Log::warning('Midtrans payload: Negative price for non-discount item', [
                    'item' => $item,
                ]);
            }
        }
        
        // Log payload for debugging (without sensitive data)
        Log::info('Midtrans payload built', [
            'order_id' => $payload['transaction_details']['order_id'],
            'gross_amount' => $payload['transaction_details']['gross_amount'],
            'item_count' => count($itemDetails),
            'calculated_total' => $calculatedTotal,
            'customer_email' => $customerEmail,
            'customer_phone_length' => strlen($customerPhone),
            'item_details_summary' => array_map(function($item) {
                return [
                    'id' => $item['id'],
                    'name' => substr($item['name'], 0, 30),
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ];
            }, $itemDetails),
        ]);
        
        return $payload;
    }

    /**
     * Map Midtrans transaction status to internal status
     */
    private function mapTransactionStatus($transactionStatus, $fraudStatus)
    {
        switch ($transactionStatus) {
            case 'capture':
                return $fraudStatus === 'accept' ? 'berhasil' : 'gagal';
            case 'settlement':
                return 'berhasil';
            case 'pending':
                return 'pending';
            case 'deny':
            case 'cancel':
            case 'expire':
                return 'gagal';
            default:
                return 'pending';
        }
    }
}
