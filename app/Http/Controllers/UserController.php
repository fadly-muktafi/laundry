<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Outlet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('outlet')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('users.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $user = User::create([
            'nama' => $request->nama,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'id_outlet' => $request->id_outlet,
        ]);

        logActivity("Menambah User: {$user->nama} (Role: {$user->role})");

        return redirect()->route('users.index')->with('success','User berhasil ditambahkan');
    }

    public function edit(User $user)
    {
        $outlets = Outlet::all();
        return view('users.edit', compact('user','outlets'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->only(['nama','username','role','id_outlet']);
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }
        $user->update($data);

        logActivity("Mengedit User: {$user->nama} (Role: {$user->role})");

        return redirect()->route('users.index')->with('success','User berhasil diupdate');
    }

    public function destroy(User $user)
    {
        logActivity("Menghapus User: {$user->nama} (Role: {$user->role})");
        $user->delete();
        return redirect()->route('users.index')->with('success','User berhasil dihapus');
    }
}
