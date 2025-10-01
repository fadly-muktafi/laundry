<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Member;
use App\Models\Paket;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['member','user','outlet','details.paket'])->get();
        return view('transaksis.index', compact('transaksis'));
    }

    public function create()
    {
        $members = Member::all();
        $pakets = Paket::all();
        return view('transaksis.create', compact('members','pakets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_member' => 'required|exists:members,id',
            'paket_id' => 'required|array',
            'paket_id.*' => 'exists:pakets,id',
            'qty' => 'required|array',
            'qty.*' => 'numeric|min:1'
        ]);

        // buat transaksi
        $transaksi = Transaksi::create([
            'id_outlet' => Auth::user()->id_outlet,
            'kode_invoice' => 'INV-'.time(),
            'id_member' => $request->id_member,
            'tgl' => now(),
            'batas_waktu' => now()->addDays(3),
            'status' => 'baru',
            'dibayar' => 'belum_dibayar',
            'id_user' => Auth::id(),
        ]);

        logActivity("Menambah Transaksi: {$transaksi->kode_invoice} untuk Member {$transaksi->member->nama}");

        // simpan detail
        foreach ($request->paket_id as $i => $paketId) {
            DetailTransaksi::create([
                'id_transaksi' => $transaksi->id,
                'id_paket' => $paketId,
                'qty' => $request->qty[$i],
                'keterangan' => $request->keterangan[$i] ?? null,
            ]);
        }

        return redirect()->route('transaksis.index')->with('success','Transaksi berhasil ditambahkan');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['member','details.paket']);
        return view('transaksis.show', compact('transaksi'));
    }

    public function edit(Transaksi $transaksi)
    {
        $members = Member::all();
        $pakets = Paket::all();
        $transaksi->load('details');
        return view('transaksis.edit', compact('transaksi','members','pakets'));
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status' => 'required|in:baru,proses,selesai,diambil',
            'dibayar' => 'required|in:dibayar,belum_dibayar',
        ]);

        $transaksi->update([
            'status' => $request->status,
            'dibayar' => $request->dibayar,
            'tgl_bayar' => $request->dibayar == 'dibayar' ? now() : null,
        ]);

        logActivity("Mengedit Transaksi: {$transaksi->kode_invoice}");

        return redirect()->route('transaksis.index')->with('success','Transaksi berhasil diupdate');
    }

    public function destroy(Transaksi $transaksi)
    {
        logActivity("Menghapus Transaksi: {$transaksi->kode_invoice}");
        $transaksi->delete();
        return redirect()->route('transaksis.index')->with('success','Transaksi berhasil dihapus');
    }

    public function cetak(Transaksi $transaksi)
    {
        $transaksi->load(['member','details.paket']);
        // Untuk generate PDF, Anda bisa menggunakan library seperti barryvdh/laravel-dompdf
        $pdf = Pdf::loadView('transaksis.cetak', compact('transaksi'));
        return $pdf->download('invoice-' . $transaksi->kode_invoice . '.pdf');
        return view('transaksis.cetak', compact('transaksi'));
    }
}
