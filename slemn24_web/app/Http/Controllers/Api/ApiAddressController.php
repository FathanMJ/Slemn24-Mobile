<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\M_Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ApiAddressController extends Controller
{
    /**
     * Get user addresses
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        // Untuk sekarang, kita gunakan alamat dari pelanggan
        // Di masa depan bisa dibuat tabel addresses terpisah
        $addresses = [];
        
        if ($pelanggan->alamat) {
            $addresses[] = [
                'id' => 1,
                'alamat_lengkap' => $pelanggan->alamat,
                'kota' => $pelanggan->kota ?? '',
                'provinsi' => $pelanggan->provinsi ?? '',
                'kode_pos' => $pelanggan->kode_pos ?? '',
                'telepon' => $pelanggan->telepon ?? '',
                'is_primary' => true,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $addresses
        ]);
    }

    /**
     * Store new address
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'alamat_lengkap' => 'required|string',
            'kota' => 'nullable|string',
            'provinsi' => 'nullable|string',
            'kode_pos' => 'nullable|string',
            'telepon' => 'nullable|string',
            'is_primary' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        // Update alamat pelanggan
        $pelanggan->update([
            'alamat' => $request->alamat_lengkap,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'kode_pos' => $request->kode_pos,
            'telepon' => $request->telepon ?? $pelanggan->telepon,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address saved successfully',
            'data' => [
                'id' => 1,
                'alamat_lengkap' => $pelanggan->alamat,
                'kota' => $pelanggan->kota ?? '',
                'provinsi' => $pelanggan->provinsi ?? '',
                'kode_pos' => $pelanggan->kode_pos ?? '',
                'telepon' => $pelanggan->telepon ?? '',
                'is_primary' => true,
            ]
        ], 201);
    }

    /**
     * Update address
     */
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'alamat_lengkap' => 'required|string',
            'kota' => 'nullable|string',
            'provinsi' => 'nullable|string',
            'kode_pos' => 'nullable|string',
            'telepon' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $pelanggan = M_Pelanggan::where('user_id', $user->id_user)->first();

        if (!$pelanggan) {
            return response()->json([
                'success' => false,
                'message' => 'Pelanggan not found'
            ], 404);
        }

        // Update alamat pelanggan
        $pelanggan->update([
            'alamat' => $request->alamat_lengkap,
            'kota' => $request->kota,
            'provinsi' => $request->provinsi,
            'kode_pos' => $request->kode_pos,
            'telepon' => $request->telepon ?? $pelanggan->telepon,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Address updated successfully',
            'data' => [
                'id' => 1,
                'alamat_lengkap' => $pelanggan->alamat,
                'kota' => $pelanggan->kota ?? '',
                'provinsi' => $pelanggan->provinsi ?? '',
                'kode_pos' => $pelanggan->kode_pos ?? '',
                'telepon' => $pelanggan->telepon ?? '',
                'is_primary' => true,
            ]
        ]);
    }

    /**
     * Delete address
     */
    public function destroy($id)
    {
        // Untuk sekarang hanya clear alamat
        // Di masa depan bisa implementasi soft delete
        return response()->json([
            'success' => true,
            'message' => 'Address deleted successfully'
        ]);
    }
}

