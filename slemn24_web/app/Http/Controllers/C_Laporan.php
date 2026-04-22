<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\M_Pesanan;
use App\Models\M_Pembayaran;
use App\Models\M_CustomOrder;
use Carbon\Carbon;

class C_Laporan extends Controller
{
    public function index(Request $request)
    {
        $range = $request->input('range', 'bulan'); // hari|bulan|tahun|custom
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        if ($range === 'custom' && $dari && $sampai) {
            $start = Carbon::parse($dari)->startOfDay();
            $end = Carbon::parse($sampai)->endOfDay();
        } elseif ($range === 'hari') {
            $start = now()->startOfDay();
            $end = now()->endOfDay();
        } elseif ($range === 'tahun') {
            $start = now()->startOfYear();
            $end = now()->endOfYear();
        } else { // bulan
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
        }

        $pesananQuery = M_Pesanan::whereBetween('dibuat_pada', [$start, $end]);
        $pembayaranQuery = M_Pembayaran::whereBetween('dibuat_pada', [$start, $end]);
        $customQuery = M_CustomOrder::whereBetween('dibuat_pada', [$start, $end]);

        $totalPesanan = (clone $pesananQuery)->count();
        $totalOmzet = (clone $pesananQuery)->sum('total');
        $totalPembayaran = (clone $pembayaranQuery)->count();
        $totalCustom = (clone $customQuery)->count();

        $ringkasan = [
            'total_pesanan' => $totalPesanan,
            'total_omzet' => $totalOmzet,
            'total_pembayaran' => $totalPembayaran,
            'total_custom_order' => $totalCustom,
            'periode' => [$start->toDateString(), $end->toDateString()],
        ];

        $recentPesanan = (clone $pesananQuery)->with('pelanggan')->orderByDesc('dibuat_pada')->limit(10)->get();

        return view('laporan.V_laporan_index', compact('range', 'dari', 'sampai', 'ringkasan', 'recentPesanan'));
    }

    /**
     * Export CSV untuk ringkasan dan 100 pesanan terbaru pada periode.
     */
    public function exportCsv(Request $request)
    {
        // Gunakan logika periode yang sama
        $range = $request->input('range', 'bulan');
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        if ($range === 'custom' && $dari && $sampai) {
            $start = \Carbon\Carbon::parse($dari)->startOfDay();
            $end = \Carbon\Carbon::parse($sampai)->endOfDay();
        } elseif ($range === 'hari') {
            $start = now()->startOfDay();
            $end = now()->endOfDay();
        } elseif ($range === 'tahun') {
            $start = now()->startOfYear();
            $end = now()->endOfYear();
        } else { // bulan
            $start = now()->startOfMonth();
            $end = now()->endOfMonth();
        }

        $pesanan = M_Pesanan::with('pelanggan')
            ->whereBetween('dibuat_pada', [$start, $end])
            ->orderByDesc('dibuat_pada')
            ->limit(100)
            ->get();

        $filename = 'laporan_' . $start->toDateString() . '_' . $end->toDateString() . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($pesanan) {
            $handle = fopen('php://output', 'w');
            // Header
            fputcsv($handle, ['ID Pesanan', 'Pelanggan', 'Total', 'Tanggal']);
            foreach ($pesanan as $p) {
                fputcsv($handle, [
                    $p->id_pesanan,
                    optional($p->pelanggan)->nama,
                    $p->total,
                    $p->dibuat_pada,
                ]);
            }
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
