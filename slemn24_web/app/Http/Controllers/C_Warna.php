<?php

namespace App\Http\Controllers;

use App\Models\M_Warna;
use Illuminate\Http\Request;

class C_Warna extends Controller
{
    public function index(){ $items = M_Warna::latest('dibuat_pada')->paginate(15); return view('masters.warna.index', compact('items')); }
    public function create(){ return view('masters.warna.create'); }
    public function store(Request $r){ $r->validate(['nama'=>'required|string|max:50','kode_hex'=>'nullable|string|max:7']); M_Warna::create($r->only('nama','kode_hex')); return redirect()->route('warna.index')->with('success','Warna ditambahkan'); }
    public function edit($id){ $item = M_Warna::findOrFail($id); return view('masters.warna.edit', compact('item')); }
    public function update(Request $r, $id){ $item = M_Warna::findOrFail($id); $r->validate(['nama'=>'required|string|max:50','kode_hex'=>'nullable|string|max:7']); $item->update($r->only('nama','kode_hex')); return redirect()->route('warna.index')->with('success','Warna diperbarui'); }
    public function destroy($id){ $item = M_Warna::findOrFail($id); $item->delete(); return back()->with('success','Warna dihapus'); }
}
