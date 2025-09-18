<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Outlet;
use Illuminate\Http\Request;

class PaketController extends Controller
{
    public function index()
    {
        $pakets = Paket::with('outlet')->get();
        return view('pakets.index', compact('pakets'));
    }

    public function create()
    {
        $outlets = Outlet::all();
        return view('pakets.create', compact('outlets'));
    }

    public function store(Request $request)
    {
        $paket = Paket::create($request->all());
        logActivity("Menambah Paket: {$paket->nama_paket}");
        return redirect()->route('pakets.index')->with('success','Paket berhasil ditambahkan');
    }

    public function edit(Paket $paket)
    {
        $outlets = Outlet::all();
        return view('pakets.edit', compact('paket','outlets'));
    }

    public function update(Request $request, Paket $paket)
    {
        $paket->update($request->all());
        logActivity("Mengedit Paket: {$paket->nama_paket}");
        return redirect()->route('pakets.index')->with('success','Paket berhasil diupdate');
    }

    public function destroy(Paket $paket)
    {
        logActivity("Menghapus Paket: {$paket->nama_paket}");
        $paket->delete();
        return redirect()->route('pakets.index')->with('success','Paket berhasil dihapus');
    }
}
