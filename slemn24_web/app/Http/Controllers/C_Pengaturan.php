<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\M_Setting;

class C_Pengaturan extends Controller
{
    public function index()
    {
        $keys = ['nama_toko','alamat_toko','logo','kurir_default','metode_bayar_default'];
        $settings = M_Setting::whereIn('key', $keys)->pluck('value','key');
        return view('pengaturan.V_pengaturan_index', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->only(['nama_toko','alamat_toko','kurir_default','metode_bayar_default']);
        foreach ($data as $k => $v) {
            M_Setting::updateOrCreate(['key' => $k], ['value' => $v]);
        }
        // logo optional: simpan path jika diupload
        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logo','public');
            M_Setting::updateOrCreate(['key' => 'logo'], ['value' => $path]);
        }
        return redirect()->route('pengaturan.index')->with('success','Pengaturan berhasil disimpan');
    }
}
