<?php

namespace App\Http\Controllers;

use App\Models\M_Produk;
use App\Models\M_Pesanan;
use App\Models\M_Pelanggan;
use App\Models\M_Pembayaran;
use Illuminate\Http\Request;

class C_Dashboard extends Controller
{
    /**
     * Menampilkan dashboard admin
     */
    public function index()
    {
        // Statistik dasar
        $totalProduk = M_Produk::count();
        $totalPesanan = M_Pesanan::count();
        $totalPelanggan = M_Pelanggan::count();
        $totalPembayaran = M_Pembayaran::sum('jumlah');

        // Produk terbaru
        $produkTerbaru = M_Produk::with('kategori')->latest()->take(5)->get();

        // Pesanan terbaru
        $pesananTerbaru = M_Pesanan::with('pelanggan')->latest()->take(5)->get();

        return view('V_dashboard', compact(
            'totalProduk',
            'totalPesanan', 
            'totalPelanggan',
            'totalPembayaran',
            'produkTerbaru',
            'pesananTerbaru'
        ));
    }
}









