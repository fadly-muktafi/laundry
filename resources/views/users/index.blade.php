@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Data User</h1>
            <p class="page-subtitle">Kelola data semua pengguna sistem</p>
        </div>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>
            Tambah User
        </a>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Role</th>
                        <th>Outlet</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        {{ substr($user->nama, 0, 1) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-dark">{{ $user->nama }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $user->username }}</td>
                            <td>
                                <span class="badge role-{{ $user->role }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td>{{ $user->outlet->nama ?? '-' }}</td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-light" type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('users.edit',$user->id) }}">
                                                <i class="fas fa-edit fa-fw me-2"></i>Edit
                                            </a>
                                        </li>
                                        <li>
                                            <form action="{{ route('users.destroy',$user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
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
                                <i class="fas fa-users fa-2x mb-3"></i>
                                <p class="mb-0">Belum ada data user.</p>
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
        font-weight: 600;
    }
    .badge {
        font-weight: 500;
        padding: 0.3rem 0.6rem;
        font-size: 0.75rem;
    }
    .badge.role-admin { background-color: #DBEAFE; color: #1E40AF; }
    .badge.role-kasir { background-color: #FEF3C7; color: #92400E; }
    .badge.role-owner { background-color: #D1FAE5; color: #065F46; }
</style>
@endpush