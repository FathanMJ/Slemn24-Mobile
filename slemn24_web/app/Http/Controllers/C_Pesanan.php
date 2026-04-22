<?php

namespace App\Http\Controllers;

use App\Models\M_Pesanan;
use App\Models\M_OrderItem;
use App\Models\M_Pengiriman;
use Illuminate\Http\Request;

class C_Pesanan extends Controller
{
    /**
     * List pesanan dengan filter status.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = M_Pesanan::with(['pelanggan'])->latest();

        if ($status) {
            $query->where('status_pembayaran', $status)->orWhere('status', $status);
        }

        $pesanan = $query->paginate(12);

        return view('pesanan.V_pesanan_index', compact('pesanan', 'status'));
    }

    /**
     * Detail pesanan: items, pembayaran, pengiriman.
     */
    public function show($id)
    {
        $pesanan = M_Pesanan::with(['pelanggan', 'orderItems.varian.produk', 'pembayaran', 'pengiriman'])
            ->findOrFail($id);

        return view('pesanan.V_pesanan_show', compact('pesanan'));
    }

    /**
     * Update status pesanan (pending/diproses/dikirim/selesai).
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:pending,diproses,dikirim,selesai',
        ]);

        $pesanan = M_Pesanan::findOrFail($id);
        // Jika tabel punya kolom status_pesanan gunakan itu; fallback ke status_pembayaran jika sementara
        if ($pesanan->getAttribute('status')) {
            $pesanan->status = $request->status;
        } else {
            $pesanan->status_pembayaran = $request->status; // sementara jika kolom status belum ada
        }
        $pesanan->save();

        return back()->with('success', 'Status pesanan berhasil diperbarui');
    }

    /**
     * Input data pengiriman saat status dikirim.
     */
    public function inputPengiriman(Request $request, $id)
    {
        $request->validate([
            'kurir' => 'required|string|max:50',
            'layanan' => 'nullable|string|max:50',
            'resi' => 'required|string|max:100',
        ]);

        $pesanan = M_Pesanan::findOrFail($id);

        $pengiriman = new M_Pengiriman();
        $pengiriman->pesanan_id = $pesanan->id_pesanan;
        $pengiriman->kurir = $request->kurir;
        $pengiriman->layanan = $request->layanan;
        $pengiriman->resi = $request->resi;
        $pengiriman->tanggal_kirim = now();
        $pengiriman->save();

        return back()->with('success', 'Data pengiriman berhasil disimpan');
    }
}
