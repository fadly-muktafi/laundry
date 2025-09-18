<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf; // pastikan sudah install dompdf

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['member','user','outlet','details.paket']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->get();

        return view('laporan.index', compact('transaksis'));
    }

    public function cetak(Request $request)
    {
        $query = Transaksi::with(['member','user','outlet','details.paket']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tgl', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->get();

        logActivity("Mencetak Laporan Transaksi (".($request->start_date ?? '-') ." - ".($request->end_date ?? '-').")");

        $pdf = Pdf::loadView('laporan.cetak', compact('transaksis'));
        return $pdf->download('laporan-transaksi.pdf');
    }
}
