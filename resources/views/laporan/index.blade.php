@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Laporan Transaksi</h1>
        <p class="page-subtitle">Laporan data transaksi laundry</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('laporan.index') }}" class="mb-4 pb-4 border-bottom">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label for="start_date" class="form-label">Dari Tanggal</label>
                    <input type="date" class="form-control" name="start_date" id="start_date" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label for="end_date" class="form-label">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="end_date" id="end_date" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-6">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-sync-alt me-1"></i> Reset
                        </a>
                        <a href="{{ route('laporan.cetak',['start_date'=>request('start_date'),'end_date'=>request('end_date')]) }}" class="btn btn-outline-success" target="_blank">
                            <i class="fas fa-print me-1"></i> Cetak PDF
                        </a>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Member</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $t)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($t->tgl)->format('d M Y') }}</td>
                        <td><span class="fw-semibold text-dark">{{ $t->kode_invoice }}</span></td>
                        <td>{{ $t->member->nama }}</td>
                        <td>
                            <span class="badge status-{{ $t->status }}">
                                {{ ucfirst($t->status) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge payment-{{ $t->dibayar == 'dibayar' ? 'paid' : 'unpaid' }}">
                                {{ ucfirst(str_replace('_', ' ', $t->dibayar)) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-5">
                            <i class="fas fa-inbox fa-2x mb-3"></i>
                            <p class="mb-0">Tidak ada data transaksi untuk periode ini.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge {
        font-weight: 500;
        padding: 0.3rem 0.6rem;
        font-size: 0.75rem;
        text-transform: capitalize;
    }
    .badge.status-baru { background-color: #FEF3C7; color: #92400E; }
    .badge.status-proses { background-color: #DBEAFE; color: #1E40AF; }
    .badge.status-selesai { background-color: #D1FAE5; color: #065F46; }
    .badge.status-diambil { background-color: #E0E7FF; color: #3730A3; }
    .badge.payment-paid { background-color: #D1FAE5; color: #065F46; }
    .badge.payment-unpaid { background-color: #FEF2F2; color: #991B1B; }
</style>
@endpush