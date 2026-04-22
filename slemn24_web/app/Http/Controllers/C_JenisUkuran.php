<?php

namespace App\Http\Controllers;

use App\Models\M_JenisUkuran;
use Illuminate\Http\Request;

class C_JenisUkuran extends Controller
{
    public function index(){ $items = M_JenisUkuran::latest('dibuat_pada')->paginate(15); return view('masters.jenis_ukuran.index', compact('items')); }
    public function create(){ return view('masters.jenis_ukuran.create'); }
    public function store(Request $r){ $r->validate(['nama'=>'required|string|max:100','harga_tambahan_jenis_ukuran'=>'nullable|numeric|min:0']); M_JenisUkuran::create($r->only('nama','harga_tambahan_jenis_ukuran')); return redirect()->route('jenis-ukuran.index')->with('success','Jenis ukuran ditambahkan'); }
    public function edit($id){ $item = M_JenisUkuran::findOrFail($id); return view('masters.jenis_ukuran.edit', compact('item')); }
    public function update(Request $r, $id){ $item = M_JenisUkuran::findOrFail($id); $r->validate(['nama'=>'required|string|max:100','harga_tambahan_jenis_ukuran'=>'nullable|numeric|min:0']); $item->update($r->only('nama','harga_tambahan_jenis_ukuran')); return redirect()->route('jenis-ukuran.index')->with('success','Jenis ukuran diperbarui'); }
    public function destroy($id){ $item = M_JenisUkuran::findOrFail($id); $item->delete(); return back()->with('success','Data dihapus'); }
}
