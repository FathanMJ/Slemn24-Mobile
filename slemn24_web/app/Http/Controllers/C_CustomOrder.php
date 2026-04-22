<?php

namespace App\Http\Controllers;

use App\Models\M_CustomOrder;
use Illuminate\Http\Request;

class C_CustomOrder extends Controller
{
    /**
     * List custom order dengan filter status.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');
        $query = M_CustomOrder::with(['orderItem.pesanan.pelanggan', 'material', 'collarType'])->latest();
        if ($status) {
            $query->where('status', $status);
        }
        $orders = $query->paginate(12);
        return view('custom.V_custom_index', compact('orders', 'status'));
    }

    /**
     * Detail custom order.
     */
    public function show($id)
    {
        $order = M_CustomOrder::with(['orderItem.varian.produk', 'orderItem.pesanan.pelanggan', 'material', 'collarType'])
            ->findOrFail($id);
        return view('custom.V_custom_show', compact('order'));
    }

    /**
     * Update status custom order: menunggu, disetujui, revisi, produksi, selesai.
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:menunggu,disetujui,revisi,produksi,selesai',
            'catatan' => 'nullable|string',
        ]);
        $order = M_CustomOrder::findOrFail($id);
        $order->status = $request->status;
        if ($request->filled('catatan')) {
            $order->catatan = $request->catatan;
        }
        $order->save();
        return back()->with('success', 'Status custom order berhasil diperbarui');
    }
}
