<?php

namespace App\Http\Controllers;

use App\Models\M_PanjangLengan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class C_PanjangLengan extends Controller
{
    public function index(){ $items = M_PanjangLengan::latest('dibuat_pada')->paginate(15); return view('masters.lengan.index', compact('items')); }
    public function create(){ return view('masters.lengan.create'); }
    public function store(Request $r){ 
        $r->validate([
            'nama'=>'required|string|max:100',
            'harga_tambahan_panjang_lengan'=>'nullable|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]); 
        
        $data = $r->only('nama','harga_tambahan_panjang_lengan');
        
        if ($r->hasFile('foto')) {
            $path = $r->file('foto')->store('public/lengan');
            $data['foto'] = str_replace('public/', '', $path);
        }
        
        M_PanjangLengan::create($data); 
        return redirect()->route('lengan.index')->with('success','Panjang lengan ditambahkan'); 
    }
    public function edit($id){ $item = M_PanjangLengan::findOrFail($id); return view('masters.lengan.edit', compact('item')); }
    public function update(Request $r, $id){ 
        $item = M_PanjangLengan::findOrFail($id); 
        $r->validate([
            'nama'=>'required|string|max:100',
            'harga_tambahan_panjang_lengan'=>'nullable|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]); 
        
        $data = $r->only('nama','harga_tambahan_panjang_lengan');
        
        if ($r->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }
            $path = $r->file('foto')->store('public/lengan');
            $data['foto'] = str_replace('public/', '', $path);
        }
        
        $item->update($data); 
        return redirect()->route('lengan.index')->with('success','Panjang lengan diperbarui'); 
    }
    public function destroy($id){ $item = M_PanjangLengan::findOrFail($id); $item->delete(); return back()->with('success','Data dihapus'); }
}
