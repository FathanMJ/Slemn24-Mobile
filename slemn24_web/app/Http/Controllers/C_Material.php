<?php

namespace App\Http\Controllers;

use App\Models\M_Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class C_Material extends Controller
{
    public function index() { $items = M_Material::latest('dibuat_pada')->paginate(15); return view('masters.material.index', compact('items')); }
    public function create() { return view('masters.material.create'); }
    public function store(Request $r) { 
        $r->validate([
            'nama'=>'required|string|max:100',
            'deskripsi'=>'nullable|string',
            'harga_tambahan_material'=>'nullable|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]); 
        
        $data = $r->only('nama','deskripsi','harga_tambahan_material');
        
        if ($r->hasFile('foto')) {
            $path = $r->file('foto')->store('public/materials');
            $data['foto'] = str_replace('public/', '', $path);
        }
        
        M_Material::create($data); 
        return redirect()->route('material.index')->with('success','Material ditambahkan'); 
    }
    public function edit($id) { $item = M_Material::findOrFail($id); return view('masters.material.edit', compact('item')); }
    public function update(Request $r, $id) { 
        $item = M_Material::findOrFail($id); 
        $r->validate([
            'nama'=>'required|string|max:100',
            'deskripsi'=>'nullable|string',
            'harga_tambahan_material'=>'nullable|numeric|min:0',
            'foto'=>'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
        ]); 
        
        $data = $r->only('nama','deskripsi','harga_tambahan_material');
        
        if ($r->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($item->foto && Storage::disk('public')->exists($item->foto)) {
                Storage::disk('public')->delete($item->foto);
            }
            $path = $r->file('foto')->store('public/materials');
            $data['foto'] = str_replace('public/', '', $path);
        }
        
        $item->update($data); 
        return redirect()->route('material.index')->with('success','Material diperbarui'); 
    }
    public function destroy($id) { $item = M_Material::findOrFail($id); $item->delete(); return back()->with('success','Material dihapus'); }
}
