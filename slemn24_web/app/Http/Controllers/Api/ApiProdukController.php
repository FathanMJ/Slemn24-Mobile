<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_Produk;
use App\Models\M_KategoriProduk;
use Illuminate\Http\Request;

class ApiProdukController extends Controller
{
    /**
     * Get all produk
     */
    public function index(Request $request)
    {
        $query = M_Produk::with(['kategori', 'varian', 'fotos']);

        // Filter by kategori
        if ($request->has('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter by tipe_produk (biasa or custom)
        if ($request->has('tipe_produk')) {
            $query->where('tipe_produk', $request->tipe_produk);
        }

        // Search by name
        if ($request->has('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'dibuat_pada');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $produks = $query->paginate($perPage);

        // Transform data untuk memastikan format konsisten
        $transformedItems = collect($produks->items())->map(function ($produk) {
            return [
                'id_produk' => $produk->id_produk,
                'id' => $produk->id_produk,
                'nama' => $produk->nama,
                'deskripsi' => $produk->deskripsi,
                'harga_dasar' => $produk->harga_dasar,
                'tipe_produk' => $produk->tipe_produk ?? 'biasa',
                'kategori_id' => $produk->kategori_id,
                'kategori' => $produk->kategori ? [
                    'id_kategori' => $produk->kategori->id_kategori,
                    'nama' => $produk->kategori->nama,
                ] : null,
                'fotos' => $produk->fotos->map(function ($foto) {
                    return [
                        'id' => $foto->id,
                        'produk_id' => $foto->produk_id,
                        'nama_file' => $foto->nama_file,
                    ];
                })->values(),
                'varian' => $produk->varian->map(function ($varian) {
                    return [
                        'id_varian' => $varian->id_varian,
                        'produk_id' => $varian->produk_id,
                        'harga_tambahan' => $varian->harga_tambahan,
                        'stok' => $varian->stok,
                    ];
                })->values(),
                'dibuat_pada' => $produk->dibuat_pada,
                'diperbarui_pada' => $produk->diperbarui_pada,
            ];
        })->toArray();

        return response()->json([
            'success' => true,
            'data' => $transformedItems,
            'pagination' => [
                'current_page' => $produks->currentPage(),
                'per_page' => $produks->perPage(),
                'total' => $produks->total(),
                'last_page' => $produks->lastPage(),
            ]
        ]);
    }

    /**
     * Get single produk
     */
    public function show($id)
    {
        $produk = M_Produk::with(['kategori', 'varian.material', 'varian.jenisUkuran', 'varian.ukuranDetail', 'fotos'])->find($id);

        if (!$produk) {
            return response()->json([
                'success' => false,
                'message' => 'Produk not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $produk
        ]);
    }

    /**
     * Search produk
     */
    public function search(Request $request)
    {
        $query = $request->get('q');

        if (!$query) {
            return response()->json([
                'success' => false,
                'message' => 'Search query is required'
            ], 400);
        }

        $produks = M_Produk::with(['kategori', 'fotos'])
            ->where('nama', 'like', '%' . $query . '%')
            ->orWhere('deskripsi', 'like', '%' . $query . '%')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $produks
        ]);
    }

    /**
     * Get produk by kategori
     */
    public function byKategori($kategoriId)
    {
        $produks = M_Produk::with(['kategori', 'fotos'])
            ->where('kategori_id', $kategoriId)
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $produks
        ]);
    }

    /**
     * Get all kategori
     */
    public function getKategori()
    {
        $kategoris = M_KategoriProduk::all();

        return response()->json([
            'success' => true,
            'data' => $kategoris
        ]);
    }
}









