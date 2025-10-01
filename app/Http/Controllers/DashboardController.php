<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Member;
use App\Models\Paket;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalTransaksi = Transaksi::count();
        $totalMember = Member::count();
        $totalPaket = Paket::count();
        $totalUser = User::count();

        // Hitung omzet total
        $omzet = Transaksi::with('details.paket')->get()->sum(function ($trx) {
            return $trx->details->sum(function ($d) {
                return $d->qty * $d->paket->harga;
            });
        });

        // Transaksi per bulan
        $transaksiBulanan = Transaksi::selectRaw('MONTH(tgl) as bulan, COUNT(*) as total')
            ->whereYear('tgl', now()->year)
            ->groupBy('bulan')
            ->pluck('total','bulan');

        // Omzet per bulan
        $omzetBulanan = Transaksi::with('details.paket')
            ->whereYear('tgl', now()->year)
            ->get()
            ->groupBy(function ($trx) {
                return \Carbon\Carbon::parse($trx->tgl)->format('n'); // bulan numerik
            })
            ->map(function ($group) {
                return $group->sum(function ($trx) {
                    return $trx->details->sum(function ($d) {
                        return $d->qty * $d->paket->harga;
                    });
                });
            });

        // Buat array 12 bulan
        $labels = [];
        $dataTransaksi = [];
        $dataOmzet = [];
        for ($i = 1; $i <= 12; $i++) {
            $labels[] = date('F', mktime(0,0,0,$i,1));
            $dataTransaksi[] = $transaksiBulanan[$i] ?? 0;
            $dataOmzet[] = $omzetBulanan[$i] ?? 0;
        }

        // Recent transactions
        $recentTransaksis = Transaksi::with(['member', 'details.paket'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'totalTransaksi','totalMember','totalPaket','totalUser','omzet','labels','dataTransaksi','dataOmzet','recentTransaksis'
        ));
    }
}
