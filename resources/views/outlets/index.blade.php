@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Data Outlet</h1>
            <p class="page-subtitle">Kelola data semua outlet laundry</p>
        </div>
        <a href="{{ route('outlets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah Outlet
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Outlet</th>
                        <th>Alamat</th>
                        <th>Telepon</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($outlets as $outlet)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        <i class="fas fa-store-alt"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-dark">{{ $outlet->nama }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $outlet->alamat }}</td>
                            <td>{{ $outlet->tlp }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('outlets.edit', $outlet->id) }}">
                                                <i class="fas fa-edit fa-fw me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li>
                                            <form action="{{ route('outlets.destroy', $outlet->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus outlet ini?')">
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
                            <td colspan="4" class="text-center text-muted py-5">
                                <i class="fas fa-store-alt fa-2x mb-3"></i>
                                <p class="mb-0">Belum ada data outlet.</p>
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
    .avatar-sm {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background-color: var(--primary-very-light);
        color: var(--primary-color);
    }
</style>
@endpush