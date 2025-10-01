@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Detail Transaksi</h1>
            <p class="page-subtitle">Detail informasi untuk invoice <span class="fw-semibold text-primary">{{ $transaksi->kode_invoice }}</span></p>
        </div>
        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>
            Kembali
        </a>
        <a href="{{ route('transaksis.cetak', $transaksi) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print me-2"></i>
            Cetak
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Detail Paket</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Nama Paket</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end pe-4">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transaksi->details as $d)
                                <tr>
                                    <td class="ps-4">
                                        <h6 class="mb-0 text-dark">{{ $d->paket->nama_paket }}</h6>
                                        @if($d->keterangan)
                                        <small class="text-muted">{{ $d->keterangan }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $d->qty }}</td>
                                    <td class="text-end">Rp {{ number_format($d->paket->harga, 0, ',', '.') }}</td>
                                    <td class="text-end pe-4 fw-semibold text-dark">Rp {{ number_format($d->qty * $d->paket->harga, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end fs-6 ps-4">Total:</td>
                                <td class="text-end fs-6 pe-4 text-dark">
                                    Rp {{ number_format($transaksi->details->sum(function($detail) { return $detail->qty * $detail->paket->harga; }), 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Member</small>
                    <div class="fw-semibold text-dark">{{ $transaksi->member->nama }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Tanggal Transaksi</small>
                    <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($transaksi->tgl)->format('d F Y') }}</div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Batas Waktu</small>
                    <div class="fw-semibold text-dark">{{ \Carbon\Carbon::parse($transaksi->batas_waktu)->format('d F Y') }}</div>
                </div>
                <hr class="my-3">
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Status</small>
                    <span class="badge status-{{ $transaksi->status }} fs-6">
                        {{ ucfirst($transaksi->status) }}
                    </span>
                </div>
                <div>
                    <small class="text-muted d-block mb-1">Pembayaran</small>
                    <span class="badge payment-{{ $transaksi->dibayar == 'dibayar' ? 'paid' : 'unpaid' }} fs-6">
                        {{ ucfirst(str_replace('_', ' ', $transaksi->dibayar)) }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge {
        font-weight: 500;
        padding: 0.35rem 0.65rem;
        font-size: 0.8rem;
        text-transform: capitalize;
    }
    .badge.status-baru { background-color: #FEF3C7; color: #92400E; }
    .badge.status-proses { background-color: #DBEAFE; color: #1E40AF; }
    .badge.status-selesai { background-color: #D1FAE5; color: #065F46; }
    .badge.status-diambil { background-color: #E0E7FF; color: #3730A3; }
    .badge.payment-paid { background-color: #D1FAE5; color: #065F46; }
    .badge.payment-unpaid { background-color: #FEF2F2; color: #991B1B; }
    .fs-6 { font-size: .9rem !important; }
</style>
@endpush