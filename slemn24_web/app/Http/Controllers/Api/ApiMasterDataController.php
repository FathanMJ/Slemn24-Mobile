<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_Material;
use App\Models\M_CollarType;
use App\Models\M_PanjangLengan;
use App\Models\M_JenisUkuran;
use App\Models\M_UkuranDetail;
use App\Models\M_Warna;
use Illuminate\Http\Request;

class ApiMasterDataController extends Controller
{
    /**
     * Get all materials
     */
    public function getMaterials()
    {
        $materials = M_Material::orderBy('nama')->get();
        
        return response()->json([
            'success' => true,
            'data' => $materials->map(function ($material) {
                return [
                    'id' => $material->id_material,
                    'nama' => $material->nama,
                    'deskripsi' => $material->deskripsi,
                    'harga_tambahan' => $material->harga_tambahan_material ?? 0,
                    'foto' => $material->foto ? asset('storage/' . $material->foto) : null,
                ];
            })
        ]);
    }

    /**
     * Get all collar types
     */
    public function getCollarTypes()
    {
        $collarTypes = M_CollarType::orderBy('nama')->get();
        
        return response()->json([
            'success' => true,
            'data' => $collarTypes->map(function ($collar) {
                return [
                    'id' => $collar->id_collar,
                    'nama' => $collar->nama,
                    'harga_tambahan' => $collar->harga_tambahan_collar ?? 0,
                    'foto' => $collar->foto ? asset($collar->foto) : null,
                ];
            })
        ]);
    }

    /**
     * Get all sleeve lengths (panjang lengan)
     */
    public function getSleeveLengths()
    {
        $sleeveLengths = M_PanjangLengan::orderBy('nama')->get();
        
        return response()->json([
            'success' => true,
            'data' => $sleeveLengths->map(function ($sleeve) {
                return [
                    'id' => $sleeve->id_panjang_lengan,
                    'nama' => $sleeve->nama,
                    'harga_tambahan' => $sleeve->harga_tambahan_panjang_lengan ?? 0,
                    'foto' => $sleeve->foto ? asset($sleeve->foto) : null,
                ];
            })
        ]);
    }

    /**
     * Get all size types (jenis ukuran)
     */
    public function getSizeTypes()
    {
        $sizeTypes = M_JenisUkuran::orderBy('nama')->get();
        
        return response()->json([
            'success' => true,
            'data' => $sizeTypes->map(function ($sizeType) {
                return [
                    'id' => $sizeType->id_jenis_ukuran,
                    'nama' => $sizeType->nama,
                    'harga_tambahan' => $sizeType->harga_tambahan_jenis_ukuran ?? 0,
                ];
            })
        ]);
    }

    /**
     * Get all size details (ukuran detail)
     */
    public function getSizeDetails()
    {
        $sizeDetails = M_UkuranDetail::orderBy('nama')->get();
        
        return response()->json([
            'success' => true,
            'data' => $sizeDetails->map(function ($sizeDetail) {
                return [
                    'id' => $sizeDetail->id_ukuran_detail,
                    'nama' => $sizeDetail->nama,
                    'harga_tambahan' => $sizeDetail->harga_tambahan_ukuran_detail ?? 0,
                ];
            })
        ]);
    }

    /**
     * Get all colors (warna)
     */
    public function getWarna()
    {
        $warnas = M_Warna::orderBy('nama')->get();
        
        return response()->json([
            'success' => true,
            'data' => $warnas->map(function ($warna) {
                return [
                    'id' => $warna->id_warna,
                    'nama' => $warna->nama,
                    'kode_hex' => $warna->kode_hex ?? null,
                ];
            })
        ]);
    }

    /**
     * Get all master data in one call
     */
    public function getAll()
    {
        return response()->json([
            'success' => true,
            'data' => [
                'materials' => M_Material::orderBy('nama')->get()->map(function ($m) {
                    return [
                        'id' => $m->id_material,
                        'nama' => $m->nama,
                        'deskripsi' => $m->deskripsi,
                        'harga_tambahan' => $m->harga_tambahan_material ?? 0,
                        'foto' => $m->foto ? asset('storage/' . $m->foto) : null,
                    ];
                }),
                'collar_types' => M_CollarType::orderBy('nama')->get()->map(function ($c) {
                    return [
                        'id' => $c->id_collar,
                        'nama' => $c->nama,
                        'harga_tambahan' => $c->harga_tambahan_collar ?? 0,
                        'foto' => $c->foto ? asset('storage/' . $c->foto) : null,
                    ];
                }),
                'sleeve_lengths' => M_PanjangLengan::orderBy('nama')->get()->map(function ($s) {
                    return [
                        'id' => $s->id_panjang_lengan,
                        'nama' => $s->nama,
                        'harga_tambahan' => $s->harga_tambahan_panjang_lengan ?? 0,
                        'foto' => $s->foto ? asset('storage/' . $s->foto) : null,
                    ];
                }),
                'size_types' => M_JenisUkuran::orderBy('nama')->get()->map(function ($st) {
                    return [
                        'id' => $st->id_jenis_ukuran,
                        'nama' => $st->nama,
                        'harga_tambahan' => $st->harga_tambahan_jenis_ukuran ?? 0,
                    ];
                }),
                'size_details' => M_UkuranDetail::orderBy('nama')->get()->map(function ($sd) {
                    return [
                        'id' => $sd->id_ukuran_detail,
                        'nama' => $sd->nama,
                        'harga_tambahan' => $sd->harga_tambahan_ukuran_detail ?? 0,
                    ];
                }),
                'warnas' => M_Warna::orderBy('nama')->get()->map(function ($w) {
                    return [
                        'id' => $w->id_warna,
                        'nama' => $w->nama,
                        'kode_hex' => $w->kode_hex ?? null,
                    ];
                }),
            ]
        ]);
    }
}



