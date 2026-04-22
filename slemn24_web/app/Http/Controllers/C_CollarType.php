<?php

namespace App\Http\Controllers;

use App\Models\M_CollarType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class C_CollarType extends Controller
{
    public function index(){ $items = M_CollarType::latest('dibuat_pada')->paginate(15); return view('masters.collar.index', compact('items')); }
    public function create(){ return view('masters.collar.create'); }
    public function store(Request $r){ 
        $r->validate([
            'nama'=>'required|string|max:100',
            'harga_tambahan_collar'=>'nullable|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]); 
        
        $data = $r->only('nama','harga_tambahan_collar');
        
        if ($r->hasFile('foto')) {
            $path = $r->file('foto')->store('public/collars');
            $data['foto'] = str_replace('public/', '', $path);
        }
        
        M_CollarType::create($data); 
        return redirect()->route('collar.index')->with('success','Collar ditambahkan'); 
    }
    public function edit($id){ $item = M_CollarType::findOrFail($id); return view('masters.collar.edit', compact('item')); }
    public function update(Request $r, $id){ 
        $item = M_CollarType::findOrFail($id); 
        $r->validate([
            'nama'=>'required|string|max:100',
            'harga_tambahan_collar'=>'nullable|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]); 
        
        $data = $r->only('nama','harga_tambahan_collar');
        
        if ($r->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }
            $path = $r->file('foto')->store('public/collars');
            $data['foto'] = str_replace('public/', '', $path);
        }
        
        $item->update($data); 
        return redirect()->route('collar.index')->with('success','Collar diperbarui'); 
    }
    public function destroy($id){ $item = M_CollarType::findOrFail($id); $item->delete(); return back()->with('success','Data dihapus'); }
}
