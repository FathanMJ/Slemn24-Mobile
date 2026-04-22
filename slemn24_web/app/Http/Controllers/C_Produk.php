<?php

namespace App\Http\Controllers;

use App\Models\M_Produk;
use App\Models\M_ProdukFoto;
use App\Models\M_VarianProduk;
use App\Models\M_UkuranDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class C_Produk extends Controller
{
    /**
     * READ: Menampilkan daftar semua produk.
     */
    public function index()
    {
        $produks = M_Produk::with('fotos')->latest()->paginate(10);
        return view('V_produk_index', compact('produks'));
    }

    /**
     * CREATE: Menampilkan form untuk membuat produk baru.
     */
    public function create()
    {
        return view('V_produk_create');
    }

    /**
     * CREATE: Menyimpan produk baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi dasar
        $rules = [
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'tipe_produk' => 'required|in:biasa,custom',
            'kategori_id' => 'nullable|integer|exists:kategori_produk,id_kategori',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        // Validasi dinamis berdasarkan tipe_produk
        if ($request->tipe_produk === 'custom') {
            $rules['harga_dasar'] = 'required|numeric|min:0';
        } else {
            $rules['harga_dasar'] = 'nullable|numeric|min:0';
            $rules['varian'] = 'required|array|min:1';
            $rules['varian.*.ukuran_detail_id'] = 'required|exists:ukuran_detail,id_ukuran_detail';
            $rules['varian.*.stok'] = 'required|integer|min:0';
            $rules['varian.*.harga_tambahan'] = 'nullable|numeric|min:0'; // Harga tambahan opsional
        }

        $messages = [
            'nama.required' => 'Nama produk wajib diisi.',
            'tipe_produk.required' => 'Tipe produk wajib dipilih.',
            'tipe_produk.in' => 'Tipe produk harus "biasa" atau "custom".',
            'harga_dasar.required' => 'Harga dasar wajib diisi untuk produk custom.',
            'harga_dasar.numeric' => 'Harga dasar harus berupa angka.',
            'harga_dasar.min' => 'Harga dasar tidak boleh negatif.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'fotos.*.image' => 'File harus berupa gambar (JPG, PNG, GIF, WEBP).',
            'fotos.*.mimes' => 'Format file harus JPG, PNG, GIF, atau WEBP.',
            'fotos.*.max' => 'Ukuran file foto tidak boleh melebihi 2MB.',
            'varian.required' => 'Produk biasa wajib memiliki minimal 1 varian.',
            'varian.min' => 'Produk biasa wajib memiliki minimal 1 varian.',
            'varian.*.ukuran_detail_id.required' => 'Ukuran detail wajib dipilih untuk setiap varian.',
            'varian.*.stok.required' => 'Stok wajib diisi untuk setiap varian produk biasa.',
            'varian.*.stok.integer' => 'Stok harus berupa angka bulat.',
            'varian.*.stok.min' => 'Stok tidak boleh negatif.',
        ];

        $request->validate($rules, $messages);

        // 1. Buat produk utama
        $produkData = $request->only('nama', 'deskripsi', 'harga_dasar', 'kategori_id', 'tipe_produk');
        if ($request->tipe_produk === 'biasa' && !$request->filled('harga_dasar')) {
            $produkData['harga_dasar'] = 0;
        }

        if ($request->tipe_produk === 'custom') {
            $produkData['stok'] = null;
        } else {
            $produkData['stok'] = 0;
        }

        $produk = M_Produk::create($produkData);

        // 2. Jika produk biasa, handle varian (wajib ada)
        $totalStok = 0;
        if ($request->tipe_produk === 'biasa' && $request->has('varian')) {
            foreach ($request->varian as $varianData) {
                if (!empty($varianData['ukuran_detail_id'])) {
                    $stokVarian = $varianData['stok'] ?? 0;
                    $totalStok += $stokVarian;

                    M_VarianProduk::create([
                        'produk_id' => $produk->id_produk,
                        'jenis_ukuran_id' => null,
                        'ukuran_detail_id' => $varianData['ukuran_detail_id'],
                        'harga_tambahan' => $varianData['harga_tambahan'] ?? 0,
                        'stok' => $stokVarian,
                        'material_id' => $varianData['material_id'] ?? null,
                        'panjang_lengan_id' => $varianData['panjang_lengan_id'] ?? null,
                    ]);
                }
            }

            $produk->update(['stok' => $totalStok]);
        }

        // 3. Jika ada file foto yang di-upload
        $fotoCount = 0;
        $fotoErrors = [];

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $file) {
                if ($file->getSize() > 2048 * 1024) {
                    $fotoErrors[] = "Foto " . ($index + 1) . " ({$file->getClientOriginalName()}) melebihi 2MB dan diabaikan.";
                    continue;
                }

                try {
                    $path = $file->store('public/produk');
                    $produk->fotos()->create(['nama_file' => $path]);
                    $fotoCount++;
                } catch (\Exception $e) {
                    $fotoErrors[] = "Foto " . ($index + 1) . " gagal diupload: " . $e->getMessage();
                }
            }
        }

        $message = 'Produk berhasil ditambahkan.';
        if ($fotoCount > 0) {
            $message .= " {$fotoCount} foto berhasil diupload.";
        }
        if (!empty($fotoErrors)) {
            $message .= " " . implode(' ', $fotoErrors);
        }

        return redirect()->route('produk.index')
                         ->with('success', $message)
                         ->with('foto_errors', $fotoErrors);
    }

    /**
     * READ: Menampilkan detail satu produk.
     */
    public function show($id)
    {
        $produk = M_Produk::with('fotos')->findOrFail($id);
        return view('V_produk_show', compact('produk'));
    }

    /**
     * UPDATE: Menampilkan form untuk mengedit produk.
     */
    public function edit($id)
    {
        $produk = M_Produk::with(['fotos', 'varian.jenisUkuran', 'varian.ukuranDetail'])->findOrFail($id);
        return view('V_produk_edit', compact('produk'));
    }

    /**
     * UPDATE: Memperbarui data produk di database.
     */
    public function update(Request $request, $id)
    {
        $produk = M_Produk::findOrFail($id);

        // Validasi dasar
        $rules = [
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'tipe_produk' => 'required|in:biasa,custom',
            'kategori_id' => 'nullable|integer|exists:kategori_produk,id_kategori',
            'fotos' => 'nullable|array',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ];

        // Validasi dinamis berdasarkan tipe_produk
        if ($request->tipe_produk === 'custom') {
            $rules['harga_dasar'] = 'required|numeric|min:0';
        } else {
            $rules['harga_dasar'] = 'nullable|numeric|min:0';
            $rules['varian'] = 'required|array|min:1';
            $rules['varian.*.ukuran_detail_id'] = 'required|exists:ukuran_detail,id_ukuran_detail';
            $rules['varian.*.stok'] = 'required|integer|min:0';
            $rules['varian.*.harga_tambahan'] = 'nullable|numeric|min:0'; // Harga tambahan opsional
        }

        $messages = [
            'nama.required' => 'Nama produk wajib diisi.',
            'tipe_produk.required' => 'Tipe produk wajib dipilih.',
            'tipe_produk.in' => 'Tipe produk harus "biasa" atau "custom".',
            'harga_dasar.required' => 'Harga dasar wajib diisi untuk produk custom.',
            'harga_dasar.numeric' => 'Harga dasar harus berupa angka.',
            'harga_dasar.min' => 'Harga dasar tidak boleh negatif.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'fotos.*.image' => 'File harus berupa gambar (JPG, PNG, GIF, WEBP).',
            'fotos.*.mimes' => 'Format file harus JPG, PNG, GIF, atau WEBP.',
            'fotos.*.max' => 'Ukuran file foto tidak boleh melebihi 2MB.',
            'varian.required' => 'Produk biasa wajib memiliki minimal 1 varian.',
            'varian.min' => 'Produk biasa wajib memiliki minimal 1 varian.',
            'varian.*.ukuran_detail_id.required' => 'Ukuran detail wajib dipilih untuk setiap varian.',
            'varian.*.stok.required' => 'Stok wajib diisi untuk setiap varian produk biasa.',
            'varian.*.stok.integer' => 'Stok harus berupa angka bulat.',
            'varian.*.stok.min' => 'Stok tidak boleh negatif.',
        ];

        $request->validate($rules, $messages);

        // 1. Update data produk utama
        $produkData = $request->only('nama', 'deskripsi', 'harga_dasar', 'kategori_id', 'tipe_produk');
        if ($request->tipe_produk === 'biasa' && !$request->filled('harga_dasar')) {
            $produkData['harga_dasar'] = 0;
        }

        if ($request->tipe_produk === 'custom') {
            $produkData['stok'] = null;
        } else {
            $produkData['stok'] = 0;
        }

        $produk->update($produkData);

        // 2. Update varian untuk produk biasa (Logika Upsert)
        $totalStok = 0;
        if ($request->tipe_produk === 'biasa') {
            if ($request->has('varian')) {
                $submittedVarianIds = [];
                $variantsData = $request->varian;

                foreach ($variantsData as $varianData) {
                    $varianId = $varianData['id_varian'] ?? null;

                    $stokVarian = $varianData['stok'] ?? 0;
                    $totalStok += $stokVarian;

                    $dataToUpsert = [
                        'produk_id' => $produk->id_produk,
                        'ukuran_detail_id' => $varianData['ukuran_detail_id'],
                        'harga_tambahan' => $varianData['harga_tambahan'] ?? 0,
                        'stok' => $stokVarian,
                        'jenis_ukuran_id' => null,
                        'material_id' => $varianData['material_id'] ?? null,
                        'panjang_lengan_id' => $varianData['panjang_lengan_id'] ?? null,
                    ];

                    $varian = M_VarianProduk::updateOrCreate(
                        ['id_varian' => $varianId, 'produk_id' => $produk->id_produk],
                        $dataToUpsert
                    );

                    $submittedVarianIds[] = $varian->id_varian;
                }

                // Hapus varian lama yang tidak ada dalam data yang dikirim
                $produk->varian()->whereNotIn('id_varian', $submittedVarianIds)->delete();

                $produk->update(['stok' => $totalStok]);
            } else {
                // Hapus semua varian
                $produk->varian()->delete();
                $produk->update(['stok' => 0]);
            }
        } else {
            // Produk custom: hapus semua varian dan set stok = null
            $produk->varian()->delete();
            $produk->update(['stok' => null]);
        }

        // 3. Jika ada file foto BARU yang di-upload
        $fotoCount = 0;
        $fotoErrors = [];

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $index => $file) {
                if ($file->getSize() > 2048 * 1024) {
                    $fotoErrors[] = "Foto " . ($index + 1) . " ({$file->getClientOriginalName()}) melebihi 2MB dan diabaikan.";
                    continue;
                }

                try {
                    $path = $file->store('public/produk');
                    $produk->fotos()->create(['nama_file' => $path]);
                    $fotoCount++;
                } catch (\Exception $e) {
                    $fotoErrors[] = "Foto " . ($index + 1) . " gagal diupload: " . $e->getMessage();
                }
            }
        }

        $message = 'Produk berhasil diperbarui.';
        if ($fotoCount > 0) {
            $message .= " {$fotoCount} foto baru berhasil diupload.";
        }
        if (!empty($fotoErrors)) {
            $message .= " " . implode(' ', $fotoErrors);
        }

        return redirect()->route('produk.index')
                         ->with('success', $message)
                         ->with('foto_errors', $fotoErrors);
    }

    /**
     * DELETE: Menghapus produk dari database.
     */
    public function destroy($id)
    {
        $produk = M_Produk::findOrFail($id);

        // WAJIB: Hapus varian terkait terlebih dahulu untuk mengatasi Foreign Key
        $produk->varian()->delete();

        $produk->delete();

        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * FUNGSI BARU: Menghapus satu foto spesifik
     */
    public function destroyFoto($id)
    {
        $foto = M_ProdukFoto::findOrFail($id);

        Storage::delete($foto->nama_file);

        $foto->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}
