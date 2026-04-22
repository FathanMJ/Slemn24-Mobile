<?php

namespace App\Http\Controllers;

use App\Models\M_Diskon;
use Illuminate\Http\Request;

class C_Diskon extends Controller
{
    public function index()
    {
        $diskon = M_Diskon::latest()->paginate(12);
        return view('diskon.V_diskon_index', compact('diskon'));
    }

    public function create()
    {
        return view('diskon.V_diskon_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|string|max:50|unique:diskon,kode',
            'persen' => 'required|numeric|min:0|max:100',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
            'minimal_jumlah' => 'nullable|numeric|min:0',
        ]);
        M_Diskon::create($request->only('kode','persen','mulai','selesai','minimal_jumlah'));
        return redirect()->route('diskon.index')->with('success', 'Diskon berhasil ditambahkan');
    }

    public function edit($id)
    {
        $d = M_Diskon::findOrFail($id);
        return view('diskon.V_diskon_edit', compact('d'));
    }

    public function update(Request $request, $id)
    {
        $d = M_Diskon::findOrFail($id);
        $request->validate([
            'kode' => 'required|string|max:50|unique:diskon,kode,'.$d->id_diskon.',id_diskon',
            'persen' => 'required|numeric|min:0|max:100',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after_or_equal:mulai',
            'minimal_jumlah' => 'nullable|numeric|min:0',
        ]);
        $d->update($request->only('kode','persen','mulai','selesai','minimal_jumlah'));
        return redirect()->route('diskon.index')->with('success', 'Diskon berhasil diperbarui');
    }

    public function destroy($id)
    {
        $d = M_Diskon::findOrFail($id);
        $d->delete();
        return back()->with('success', 'Diskon dihapus');
    }
}
