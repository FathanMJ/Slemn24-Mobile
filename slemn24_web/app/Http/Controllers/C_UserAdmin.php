<?php

namespace App\Http\Controllers;

use App\Models\M_User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class C_UserAdmin extends Controller
{
    public function index()
    {
        $users = M_User::orderByDesc('dibuat_pada')->paginate(15);
        return view('users.V_users_index', compact('users'));
    }

    public function create()
    {
        return view('users.V_users_create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:superadmin,admin,cs',
        ]);
        M_User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('users.index')->with('success', 'User dibuat');
    }

    public function edit($id)
    {
        $u = M_User::findOrFail($id);
        return view('users.V_users_edit', compact('u'));
    }

    public function update(Request $request, $id)
    {
        $u = M_User::findOrFail($id);
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,'.$u->id_user.',id_user',
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:superadmin,admin,cs',
        ]);
        $u->nama = $request->nama;
        $u->email = $request->email;
        $u->role = $request->role;
        if ($request->filled('password')) {
            $u->password = Hash::make($request->password);
        }
        $u->save();
        return redirect()->route('users.index')->with('success', 'User diperbarui');
    }

    public function destroy($id)
    {
        $u = M_User::with('pelanggan')->findOrFail($id);
        
        // Hapus pelanggan terlebih dahulu jika ada (akan dihandle oleh boot method juga)
        // Tapi kita load dulu untuk memastikan cascade delete bekerja
        if ($u->pelanggan) {
            $u->pelanggan->delete();
        }
        
        // Hapus user (boot method akan handle cascade delete juga)
        $u->delete();
        
        return back()->with('success', 'User dan data terkait berhasil dihapus');
    }
}
