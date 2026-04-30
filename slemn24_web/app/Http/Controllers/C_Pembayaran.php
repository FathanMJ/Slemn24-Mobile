<?php

namespace App\Http\Controllers;

use App\Models\M_Pesanan;
use App\Models\M_Pembayaran;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class C_Pembayaran extends Controller
{
    private $midtransService;

    public function __construct(MidtransService $midtransService)
    {
        $this->midtransService = $midtransService;
    }

    /**
     * Menampilkan daftar pembayaran
     */
    public function index()
    {
        $pembayarans = M_Pembayaran::with(['pesanan.pelanggan'])
            ->latest()
            ->paginate(20);

        return view('V_pembayaran_index', compact('pembayarans'));
    }

    /**
     * Menampilkan detail pembayaran
     */
    public function show($id)
    {
        $pembayaran = M_Pembayaran::with(['pesanan.pelanggan', 'pesanan.orderItems.varian.produk'])
            ->findOrFail($id);

        return view('V_pembayaran_show', compact('pembayaran'));
    }

    /**
     * Update status pembayaran manual
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,berhasil,gagal,refund'
        ]);

        $pembayaran = M_Pembayaran::findOrFail($id);
        $pembayaran->update(['status' => $request->status]);

        // Update status pesanan jika pembayaran berhasil
        if ($request->status === 'berhasil') {
            $pembayaran->pesanan->update(['status_pembayaran' => 'lunas']);
        }

        return redirect()->route('pembayaran.index')
            ->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    /**
     * Handle Midtrans notification
     */
    public function handleNotification(Request $request)
    {
        try {
            $orderId = $request->input('order_id');
            $statusCode = $request->input('status_code');
            $grossAmount = $request->input('gross_amount');
            $signatureKey = $request->input('signature_key');
            $transactionStatus = $request->input('transaction_status');
            $fraudStatus = $request->input('fraud_status');

            // Verify signature
            if (!$this->midtransService->verifyNotification($orderId, $statusCode, $grossAmount, $signatureKey)) {
                return response()->json(['status' => 'error', 'message' => 'Invalid signature']);
            }

            // Find pesanan
            $pesanan = M_Pesanan::where('id_pesanan', $orderId)->first();
            if (!$pesanan) {
                return response()->json(['status' => 'error', 'message' => 'Order not found']);
            }

            DB::beginTransaction();

            try {
                // Update pembayaran
                $pembayaran = M_Pembayaran::where('pesanan_id', $pesanan->id_pesanan)->first();
                if ($pembayaran) {
                    $pembayaran->update([
                        'status' => $this->mapTransactionStatus($transactionStatus, $fraudStatus),
                        'transaksi_id' => $request->input('transaction_id'),
                    ]);
                }

                // Update status pesanan
                if ($transactionStatus === 'settlement' && $fraudStatus === 'accept') {
                    $pesanan->update(['status_pembayaran' => 'lunas']);
                } elseif ($transactionStatus === 'cancel' || $transactionStatus === 'deny' || $transactionStatus === 'expire') {
                    $pesanan->update(['status_pembayaran' => 'gagal']);
                }

                DB::commit();

                return response()->json(['status' => 'ok']);

            } catch (\Exception $e) {
                DB::rollback();
                throw $e;
            }

        } catch (\Exception $e) {
            Log::error('Midtrans notification error', [
                'message' => $e->getMessage(),
                'request' => $request->all()
            ]);

            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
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
