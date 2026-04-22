<?php

namespace App\Http\Controllers;

use App\Models\M_KategoriProduk;
use Illuminate\Http\Request;

class C_Kategori extends Controller
{
    /**
     * Menampilkan daftar kategori
     */
    public function index()
    {
        $kategoris = M_KategoriProduk::latest()->paginate(10);
        return view('V_kategori_index', compact('kategoris'));
    }

    /**
     * Menampilkan form tambah kategori
     */
    public function create()
    {
        return view('V_kategori_create');
    }

    /**
     * Menyimpan kategori baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_produk,nama',
        ], [
            'nama.required' => 'Nama kategori wajib diisi',
            'nama.max' => 'Nama kategori maksimal 100 karakter',
            'nama.unique' => 'Nama kategori sudah ada',
        ]);

        M_KategoriProduk::create($request->only('nama'));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail kategori
     */
    public function show($id)
    {
        $kategori = M_KategoriProduk::with('produk')->findOrFail($id);
        return view('V_kategori_show', compact('kategori'));
    }

    /**
     * Menampilkan form edit kategori
     */
    public function edit($id)
    {
        $kategori = M_KategoriProduk::findOrFail($id);
        return view('V_kategori_edit', compact('kategori'));
    }

    /**
     * Update kategori
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100|unique:kategori_produk,nama,' . $id . ',id_kategori',
        ], [
            'nama.required' => 'Nama kategori wajib diisi',
            'nama.max' => 'Nama kategori maksimal 100 karakter',
            'nama.unique' => 'Nama kategori sudah ada',
        ]);

        $kategori = M_KategoriProduk::findOrFail($id);
        $kategori->update($request->only('nama'));

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Hapus kategori
     */
    public function destroy($id)
    {
        $kategori = M_KategoriProduk::findOrFail($id);
        
        // Cek apakah kategori memiliki produk
        if ($kategori->produk()->count() > 0) {
            return redirect()->route('kategori.index')
                ->with('error', 'Tidak dapat menghapus kategori yang memiliki produk.');
        }

        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}









