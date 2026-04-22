<?php

namespace App\Http\Controllers;

use App\Models\M_Pelanggan;
use Illuminate\Http\Request;

class C_PelangganAdmin extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = M_Pelanggan::with('user')->latest('dibuat_pada');
        if ($q) {
            $query->where(function($w) use ($q) {
                $w->where('nama', 'like', "%$q%")
                  ->orWhere('email', 'like', "%$q%")
                  ->orWhere('telepon', 'like', "%$q%");
            });
        }
        $pelanggan = $query->paginate(15);
        return view('pelanggan.V_pelanggan_index', compact('pelanggan', 'q'));
    }

    public function show($id)
    {
        $p = M_Pelanggan::with(['user', 'pesanan'])->findOrFail($id);
        return view('pelanggan.V_pelanggan_show', compact('p'));
    }
}
