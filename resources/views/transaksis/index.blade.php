@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Data Transaksi</h1>
            <p class="page-subtitle">Kelola data transaksi laundry</p>
        </div>
        <a href="{{ route('transaksis.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Transaksi
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Member</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksis as $transaksi)
                        <tr>
                            <td>
                                <span class="fw-semibold text-dark">{{ $transaksi->kode_invoice }}</span>
                            </td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tgl)->format('d M Y') }}</td>
                            <td>
                                @php
                                    $total = $transaksi->details->sum(function($detail) {
                                        return $detail->qty * $detail->paket->harga;
                                    });
                                @endphp
                                <span class="fw-semibold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                <span class="badge status-{{ $transaksi->status }}">
                                    {{ ucfirst($transaksi->status) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge payment-{{ $transaksi->dibayar == 'dibayar' ? 'paid' : 'unpaid' }}">
                                    {{ ucfirst(str_replace('_', ' ', $transaksi->dibayar)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="{{ route('transaksis.show', $transaksi->id) }}"><i class="fas fa-eye fa-fw me-2"></i>Detail</a></li>
                                        <li><a class="dropdown-item" href="{{ route('transaksis.edit', $transaksi->id) }}"><i class="fas fa-edit fa-fw me-2"></i>Edit</a></li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form action="{{ route('transaksis.destroy', $transaksi->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus transaksi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit"><i class="fas fa-trash fa-fw me-2"></i>Hapus</button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
                                <i class="fas fa-exchange-alt fa-2x mb-3"></i>
                                <p class="mb-0">Belum ada data transaksi.</p>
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