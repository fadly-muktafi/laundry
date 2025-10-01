@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Data Paket</h1>
            <p class="page-subtitle">Kelola data semua paket laundry</p>
        </div>
        <a href="{{ route('pakets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Paket
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Paket</th>
                        <th>Outlet</th>
                        <th>Jenis</th>
                        <th>Harga</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pakets as $paket)
                        <tr>
                            <td>
                                <h6 class="mb-0 fw-semibold text-dark">{{ $paket->nama_paket }}</h6>
                            </td>
                            <td>{{ $paket->outlet->nama ?? '-' }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">{{ ucfirst($paket->jenis) }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">Rp {{ number_format($paket->harga,0,',','.') }}</span>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('pakets.edit',$paket->id) }}">
                                                <i class="fas fa-edit fa-fw me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li>
                                            <form action="{{ route('pakets.destroy',$paket->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus paket ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button class="dropdown-item text-danger" type="submit">
                                                    <i class="fas fa-trash fa-fw me-2"></i>Hapus
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fas fa-box-open fa-2x mb-3"></i>
                                <p class="mb-0">Belum ada data paket.</p>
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
    }
</style>
@endpush