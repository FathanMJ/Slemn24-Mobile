<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_CustomOrder;
use App\Models\M_OrderItem;
use App\Models\M_Pelanggan;
use App\Models\M_Pembayaran;
use App\Models\M_PembayaranHistory;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ApiCustomOrderController extends Controller
{
    protected $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }
    /**
     * Get user's custom orders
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

        $customOrders = M_CustomOrder::with(['orderItem.pesanan', 'material', 'collarType'])
            ->whereHas('orderItem.pesanan', function($query) use ($pelanggan) {
                $query->where('pelanggan_id', $pelanggan->id_pelanggan);
            })
            ->orderBy('dibuat_pada', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $customOrders
        ]);
    }

    /**
     * Create new custom order
     */
    public function store(Request $request)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'order_item_id' => 'required|exists:order_items,id_order_item',
            'file_desain' => 'required|file|mimes:jpg,jpeg,png,pdf|max:10240', // 10MB max
            'catatan' => 'nullable|string',
            'material_id' => 'nullable|exists:material,id_material',
            'collar_type_id' => 'nullable|exists:collar_type,id_collar',
            'ukuran_opsional' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();
        try {
            // Upload file desain
            $filePath = $request->file('file_desain')->store('public/custom-orders');

            // Create custom order
            $customOrder = M_CustomOrder::create([
                'order_item_id' => $request->order_item_id,
                'file_desain' => $filePath,
                'catatan' => $request->catatan,
                'status' => 'menunggu_konfirmasi',
                'material_id' => $request->material_id,
                'collar_type_id' => $request->collar_type_id,
                'ukuran_opsional' => $request->ukuran_opsional ?? false,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Custom order created successfully',
                'data' => $customOrder->load(['orderItem.pesanan', 'material', 'collarType'])
            ], 201);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create custom order',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get single custom order
     */
    public function show($id)
    {
        $customOrder = M_CustomOrder::with(['orderItem.pesanan', 'material', 'collarType'])
            ->find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $customOrder
        ]);
    }

    /**
     * Update custom order status (legacy - untuk backward compatibility)
     */
    public function updateStatus(Request $request, $id)
    {
        $customOrder = M_CustomOrder::find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'status' => 'required|in:menunggu_konfirmasi,disetujui,produksi,selesai,batal'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $customOrder->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'data' => $customOrder
        ]);
    }

    /**
     * Update production status (dengan validasi pembayaran)
     */
    public function updateProductionStatus(Request $request, $id)
    {
        $customOrder = M_CustomOrder::find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'status_produksi' => 'required|in:menunggu_dp,desain_disetujui,proses_produksi,finishing,siap_dikirim,selesai'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $newStatus = $request->status_produksi;

        // Validasi: tidak bisa mulai produksi jika DP belum dibayar
        if (in_array($newStatus, ['desain_disetujui', 'proses_produksi', 'finishing', 'siap_dikirim']) && !$customOrder->isDPPaid()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa memulai produksi. DP belum dibayar.'
            ], 400);
        }

        // Validasi: tidak bisa siap dikirim jika belum lunas
        if ($newStatus === 'siap_dikirim' && !$customOrder->isPaidOff()) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak bisa mengubah status ke siap dikirim. Pembayaran belum lunas.'
            ], 400);
        }

        // Update status produksi
        $customOrder->update(['status_produksi' => $newStatus]);

        // Update status pembayaran jika produksi selesai dan belum lunas
        if ($newStatus === 'siap_dikirim' && $customOrder->status_pembayaran === 'dp_terbayar') {
            $customOrder->update(['status_pembayaran' => 'menunggu_pelunasan']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status produksi berhasil diupdate',
            'data' => $customOrder->load(['orderItem.pesanan', 'material', 'collarType', 'pembayaranHistory'])
        ]);
    }

    /**
     * Get available materials
     */
    public function getMaterials()
    {
        $materials = \App\Models\M_Material::all();

        return response()->json([
            'success' => true,
            'data' => $materials
        ]);
    }

    /**
     * Get available collar types
     */
    public function getCollarTypes()
    {
        $collarTypes = \App\Models\M_CollarType::all();

        return response()->json([
            'success' => true,
            'data' => $collarTypes
        ]);
    }

    /**
     * Admin: Update final price setelah cek desain
     */
    public function updateFinalPrice(Request $request, $id)
    {
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'total_final' => 'required|numeric|min:0',
            'dp_minimal' => 'nullable|numeric|min:0', // Optional: minimal DP jika tidak 50%
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $customOrder = M_CustomOrder::find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        DB::beginTransaction();
        try {
            $totalFinal = (float) $request->total_final;

            // Hitung DP: 50% atau minimal yang ditentukan
            $dpMinimal = $request->dp_minimal ?? 200000; // Default minimal 200k
            $dp50Percent = $totalFinal * 0.5;
            $dp = max($dp50Percent, $dpMinimal);

            $customOrder->update([
                'total_final' => $totalFinal,
                'dp' => $dp,
                'status_pembayaran' => 'menunggu_dp',
                'status_produksi' => 'menunggu_dp',
            ]);

            DB::commit();

            // TODO: Kirim notifikasi ke pelanggan
            // NotificationService::sendCustomOrderPriceNotification($customOrder);

            return response()->json([
                'success' => true,
                'message' => 'Harga final berhasil diupdate. Pelanggan akan menerima notifikasi untuk melakukan pembayaran DP.',
                'data' => [
                    'custom_order' => $customOrder->load(['orderItem.pesanan', 'material', 'collarType']),
                    'total_final' => $totalFinal,
                    'dp' => $dp,
                    'sisa_pelunasan' => $totalFinal - $dp,
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to update final price', [
                'custom_order_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to update final price',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Pelanggan: Bayar DP
     */
    public function payDownPayment(Request $request, $id)
    {
        $customOrder = M_CustomOrder::with(['orderItem.pesanan.pelanggan.user'])->find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        // Validasi status
        if ($customOrder->status_pembayaran !== 'menunggu_dp') {
            return response()->json([
                'success' => false,
                'message' => 'Status pembayaran tidak valid. Status saat ini: ' . $customOrder->status_pembayaran
            ], 400);
        }

        if (!$customOrder->total_final || !$customOrder->dp) {
            return response()->json([
                'success' => false,
                'message' => 'Harga final belum ditentukan oleh admin'
            ], 400);
        }

        // Cek apakah sudah ada pembayaran DP yang berhasil
        $existingDP = M_PembayaranHistory::where('custom_order_id', $customOrder->id_custom_order)
            ->where('tipe', 'DP')
            ->where('status', 'berhasil')
            ->first();

        if ($existingDP) {
            return response()->json([
                'success' => false,
                'message' => 'DP sudah dibayar sebelumnya'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $pelanggan = $customOrder->orderItem->pesanan->pelanggan;
            $user = $pelanggan->user;

            // Buat order ID untuk Midtrans
            $orderId = 'CUSTOM-DP-' . $customOrder->id_custom_order . '-' . time();

            // Build Midtrans payload
            $midtransPayload = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) round($customOrder->dp),
                ],
                'item_details' => [
                    [
                        'id' => 'DP-CUSTOM-' . $customOrder->id_custom_order,
                        'name' => 'DP Custom Order #' . $customOrder->id_custom_order,
                        'price' => (int) round($customOrder->dp),
                        'quantity' => 1,
                    ]
                ],
                'customer_details' => [
                    'first_name' => $pelanggan->nama ?? 'Pelanggan',
                    'email' => $user->email ?? 'customer@example.com',
                    'phone' => $pelanggan->no_telepon ?? '',
                ],
                'callbacks' => [
                    'finish' => config('app.url') . '/payment/custom-order/finish',
                    'unfinish' => config('app.url') . '/payment/custom-order/unfinish',
                    'error' => config('app.url') . '/payment/custom-order/error',
                ],
            ];

            // Create snap token
            $snapResponse = $this->midtransService->createSnapToken($midtransPayload);

            if (!$snapResponse || empty($snapResponse['token'])) {
                throw new \Exception('Gagal membuat pembayaran Midtrans');
            }

            // Simpan ke pembayaran_history sebagai pending
            M_PembayaranHistory::create([
                'custom_order_id' => $customOrder->id_custom_order,
                'pesanan_id' => $customOrder->orderItem->pesanan->id_pesanan,
                'metode' => 'midtrans',
                'tipe' => 'DP',
                'jumlah' => $customOrder->dp,
                'status' => 'pending',
                'transaksi_id' => $orderId,
                'keterangan' => 'Pembayaran DP Custom Order #' . $customOrder->id_custom_order,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran DP berhasil dibuat',
                'data' => [
                    'snap_token' => $snapResponse['token'],
                    'snap_redirect_url' => $snapResponse['redirect_url'] ?? null,
                    'amount' => $customOrder->dp,
                    'type' => 'DP',
                    'order_id' => $orderId,
                    'environment' => $this->midtransService->isProduction() ? 'production' : 'sandbox',
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to create DP payment', [
                'custom_order_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pembayaran DP',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Pelanggan: Bayar Pelunasan
     */
    public function payRemaining(Request $request, $id)
    {
        $customOrder = M_CustomOrder::with(['orderItem.pesanan.pelanggan.user', 'pembayaranHistory'])->find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        // Validasi status
        if ($customOrder->status_pembayaran !== 'menunggu_pelunasan') {
            return response()->json([
                'success' => false,
                'message' => 'Status pembayaran tidak valid. Status saat ini: ' . $customOrder->status_pembayaran
            ], 400);
        }

        // Hitung sisa pelunasan
        $totalPaid = $customOrder->pembayaranHistory()
            ->where('status', 'berhasil')
            ->sum('jumlah');

        $remaining = $customOrder->total_final - $totalPaid;

        if ($remaining <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan sudah lunas'
            ], 400);
        }

        DB::beginTransaction();
        try {
            $pelanggan = $customOrder->orderItem->pesanan->pelanggan;
            $user = $pelanggan->user;

            // Buat order ID untuk Midtrans
            $orderId = 'CUSTOM-PELUNASAN-' . $customOrder->id_custom_order . '-' . time();

            // Build Midtrans payload
            $midtransPayload = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => (int) round($remaining),
                ],
                'item_details' => [
                    [
                        'id' => 'PELUNASAN-CUSTOM-' . $customOrder->id_custom_order,
                        'name' => 'Pelunasan Custom Order #' . $customOrder->id_custom_order,
                        'price' => (int) round($remaining),
                        'quantity' => 1,
                    ]
                ],
                'customer_details' => [
                    'first_name' => $pelanggan->nama ?? 'Pelanggan',
                    'email' => $user->email ?? 'customer@example.com',
                    'phone' => $pelanggan->no_telepon ?? '',
                ],
                'callbacks' => [
                    'finish' => config('app.url') . '/payment/custom-order/finish',
                    'unfinish' => config('app.url') . '/payment/custom-order/unfinish',
                    'error' => config('app.url') . '/payment/custom-order/error',
                ],
            ];

            // Create snap token
            $snapResponse = $this->midtransService->createSnapToken($midtransPayload);

            if (!$snapResponse || empty($snapResponse['token'])) {
                throw new \Exception('Gagal membuat pembayaran Midtrans');
            }

            // Simpan ke pembayaran_history sebagai pending
            M_PembayaranHistory::create([
                'custom_order_id' => $customOrder->id_custom_order,
                'pesanan_id' => $customOrder->orderItem->pesanan->id_pesanan,
                'metode' => 'midtrans',
                'tipe' => 'Pelunasan',
                'jumlah' => $remaining,
                'status' => 'pending',
                'transaksi_id' => $orderId,
                'keterangan' => 'Pelunasan Custom Order #' . $customOrder->id_custom_order,
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran pelunasan berhasil dibuat',
                'data' => [
                    'snap_token' => $snapResponse['token'],
                    'snap_redirect_url' => $snapResponse['redirect_url'] ?? null,
                    'amount' => $remaining,
                    'type' => 'Pelunasan',
                    'remaining' => $remaining,
                    'order_id' => $orderId,
                    'environment' => $this->midtransService->isProduction() ? 'production' : 'sandbox',
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Failed to create remaining payment', [
                'custom_order_id' => $id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat pembayaran pelunasan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get payment status
     */
    public function getPaymentStatus($id)
    {
        $customOrder = M_CustomOrder::with(['pembayaranHistory', 'orderItem.pesanan'])->find($id);

        if (!$customOrder) {
            return response()->json([
                'success' => false,
                'message' => 'Custom order not found'
            ], 404);
        }

        $totalPaid = $customOrder->pembayaranHistory()
            ->where('status', 'berhasil')
            ->sum('jumlah');

        $remaining = $customOrder->total_final ? max(0, $customOrder->total_final - $totalPaid) : 0;

        return response()->json([
            'success' => true,
            'data' => [
                'custom_order_id' => $customOrder->id_custom_order,
                'total_final' => $customOrder->total_final,
                'dp' => $customOrder->dp,
                'total_paid' => $totalPaid,
                'remaining' => $remaining,
                'status_pembayaran' => $customOrder->status_pembayaran,
                'status_produksi' => $customOrder->status_produksi,
                'payment_history' => $customOrder->pembayaranHistory->map(function($payment) {
                    return [
                        'id' => $payment->id_pembayaran_history,
                        'tipe' => $payment->tipe,
                        'jumlah' => $payment->jumlah,
                        'status' => $payment->status,
                        'metode' => $payment->metode,
                        'transaksi_id' => $payment->transaksi_id,
                        'tanggal' => $payment->dibuat_pada,
                    ];
                }),
            ]
        ]);
    }

    /**
     * Handle Midtrans payment notification untuk custom order
     */
    public function paymentNotification(Request $request)
    {
        $orderId = $request->input('order_id');
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');
        $transactionStatus = $request->input('transaction_status');
        $fraudStatus = $request->input('fraud_status');
        $transactionId = $request->input('transaction_id');

        Log::info('Custom Order Payment Notification', [
            'order_id' => $orderId,
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus,
        ]);

        // Verify signature
        if (!$this->midtransService->verifyNotification($orderId, $statusCode, $grossAmount, $signatureKey)) {
            Log::warning('Custom Order Payment Notification: Invalid signature', [
                'order_id' => $orderId
            ]);
            return response()->json(['status' => 'error', 'message' => 'Invalid signature'], 403);
        }

        // Parse order ID untuk mendapatkan custom_order_id
        // Format: CUSTOM-DP-{id}-{timestamp} atau CUSTOM-PELUNASAN-{id}-{timestamp}
        if (!preg_match('/CUSTOM-(?:DP|PELUNASAN)-(\d+)-/', $orderId, $matches)) {
            Log::warning('Custom Order Payment Notification: Invalid order ID format', [
                'order_id' => $orderId
            ]);
            return response()->json(['status' => 'error', 'message' => 'Invalid order ID format'], 400);
        }

        $customOrderId = (int) $matches[1];
        $customOrder = M_CustomOrder::with(['orderItem.pesanan'])->find($customOrderId);

        if (!$customOrder) {
            Log::warning('Custom Order Payment Notification: Custom order not found', [
                'order_id' => $orderId,
                'custom_order_id' => $customOrderId
            ]);
            return response()->json(['status' => 'error', 'message' => 'Custom order not found'], 404);
        }

        DB::beginTransaction();
        try {
            // Map transaction status
            $paymentStatus = $this->mapTransactionStatus($transactionStatus, $fraudStatus);

            // Update pembayaran_history
            $pembayaranHistory = M_PembayaranHistory::where('transaksi_id', $orderId)->first();

            if ($pembayaranHistory) {
                $pembayaranHistory->update([
                    'status' => $paymentStatus,
                    'transaksi_id' => $transactionId ?? $orderId,
                ]);
            } else {
                // Jika tidak ditemukan, buat baru (fallback)
                $tipe = strpos($orderId, 'DP') !== false ? 'DP' : 'Pelunasan';
                M_PembayaranHistory::create([
                    'custom_order_id' => $customOrder->id_custom_order,
                    'pesanan_id' => $customOrder->orderItem->pesanan->id_pesanan,
                    'metode' => 'midtrans',
                    'tipe' => $tipe,
                    'jumlah' => (float) $grossAmount,
                    'status' => $paymentStatus,
                    'transaksi_id' => $transactionId ?? $orderId,
                    'keterangan' => 'Pembayaran ' . $tipe . ' via Midtrans',
                ]);
            }

            // Update custom_order status berdasarkan pembayaran
            if ($paymentStatus === 'berhasil') {
                // Cek total yang sudah dibayar
                $totalPaid = M_PembayaranHistory::where('custom_order_id', $customOrder->id_custom_order)
                    ->where('status', 'berhasil')
                    ->sum('jumlah');

                // Tentukan tipe pembayaran dari order_id
                $isDP = strpos($orderId, 'DP') !== false;

                if ($isDP) {
                    // DP berhasil dibayar
                    $customOrder->update([
                        'status_pembayaran' => 'dp_terbayar',
                        'status_produksi' => 'desain_disetujui', // Bisa mulai produksi
                    ]);
                } else {
                    // Pelunasan berhasil dibayar
                    if ($totalPaid >= $customOrder->total_final) {
                        $customOrder->update([
                            'status_pembayaran' => 'lunas',
                            'status_produksi' => 'siap_dikirim',
                        ]);
                    } else {
                        // Masih ada sisa (tidak seharusnya terjadi, tapi handle)
                        $customOrder->update([
                            'status_pembayaran' => 'menunggu_pelunasan',
                        ]);
                    }
                }
            } elseif ($paymentStatus === 'gagal') {
                // Pembayaran gagal, kembalikan status jika perlu
                // Jangan ubah status jika sudah ada pembayaran sebelumnya yang berhasil
                $hasSuccessfulPayment = M_PembayaranHistory::where('custom_order_id', $customOrder->id_custom_order)
                    ->where('status', 'berhasil')
                    ->exists();

                if (!$hasSuccessfulPayment) {
                    // Jika belum ada pembayaran yang berhasil, kembalikan ke menunggu_dp
                    $customOrder->update([
                        'status_pembayaran' => 'menunggu_dp',
                    ]);
                }
            }

            DB::commit();

            Log::info('Custom Order Payment Notification: Processed successfully', [
                'custom_order_id' => $customOrderId,
                'payment_status' => $paymentStatus,
                'order_status' => $customOrder->status_pembayaran,
            ]);

            return response()->json(['status' => 'ok']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Custom Order Payment Notification: Processing error', [
                'message' => $e->getMessage(),
                'order_id' => $orderId,
                'custom_order_id' => $customOrderId,
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    /**
     * Map Midtrans transaction status to our status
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
