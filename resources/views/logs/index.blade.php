@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Activity Logs</h1>
        <p class="page-subtitle">Catatan semua aktivitas dalam sistem</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Waktu</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3">
                                        {{ substr($log->user->nama ?? 'S', 0, 1) }}
                                    </div>
                                    <div>
                                        <h6 class="mb-0 fw-semibold text-dark">{{ $log->user->nama ?? 'Sistem' }}</h6>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $log->activity }}</td>
                            <td>{{ $log->created_at->diffForHumans() }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td class="text-muted"><small>{{ Str::limit($log->user_agent, 50) }}</small></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="fas fa-history fa-2x mb-3"></i>
                                <p class="mb-0">Belum ada log aktivitas.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if ($logs->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links() }}
            </div>
        @endif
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
</style>
@endpush