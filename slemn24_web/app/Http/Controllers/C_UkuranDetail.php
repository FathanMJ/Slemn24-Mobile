<?php

namespace App\Http\Controllers;

use App\Models\M_UkuranDetail;
use Illuminate\Http\Request;

class C_UkuranDetail extends Controller
{
    public function index(){ $items = M_UkuranDetail::latest('dibuat_pada')->paginate(15); return view('masters.ukuran_detail.index', compact('items')); }
    public function create(){ return view('masters.ukuran_detail.create'); }
    public function store(Request $r){ $r->validate(['nama'=>'required|string|max:100','harga_tambahan_ukuran_detail'=>'nullable|numeric|min:0']); M_UkuranDetail::create($r->only('nama','harga_tambahan_ukuran_detail')); return redirect()->route('ukuran-detail.index')->with('success','Ukuran detail ditambahkan'); }
    public function edit($id){ $item = M_UkuranDetail::findOrFail($id); return view('masters.ukuran_detail.edit', compact('item')); }
    public function update(Request $r, $id){ $item = M_UkuranDetail::findOrFail($id); $r->validate(['nama'=>'required|string|max:100','harga_tambahan_ukuran_detail'=>'nullable|numeric|min:0']); $item->update($r->only('nama','harga_tambahan_ukuran_detail')); return redirect()->route('ukuran-detail.index')->with('success','Ukuran detail diperbarui'); }
    public function destroy($id){ $item = M_UkuranDetail::findOrFail($id); $item->delete(); return back()->with('success','Data dihapus'); }
}
