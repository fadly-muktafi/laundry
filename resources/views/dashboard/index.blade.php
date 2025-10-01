@extends('layouts.app')

@section('content')
<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang kembali, {{ auth()->user()->nama }}!</p>
        </div>
        {{-- Optional: Add date filter or other controls here --}}
    </div>
</div>

<!-- Stats Cards -->
<div class="row">
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="stat-icon bg-primary-very-light text-primary me-4">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <div>
                    <p class="text-muted mb-1 fw-semibold">Total Transaksi</p>
                    <h3 class="stat-value">{{ $totalTransaksi }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="stat-icon bg-primary-very-light text-primary me-4">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <p class="text-muted mb-1 fw-semibold">Total Member</p>
                    <h3 class="stat-value">{{ $totalMember }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="stat-icon bg-primary-very-light text-primary me-4">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <p class="text-muted mb-1 fw-semibold">Total Paket</p>
                    <h3 class="stat-value">{{ $totalPaket }}</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
        <div class="card h-100">
            <div class="card-body p-4 d-flex align-items-center">
                <div class="stat-icon bg-primary-very-light text-primary me-4">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <p class="text-muted mb-1 fw-semibold">Total User</p>
                    <h3 class="stat-value">{{ $totalUser }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <h5 class="card-title mb-4">Statistik Omzet & Transaksi ({{ now()->year }})</h5>
                <div style="height: 320px;">
                    <canvas id="mainChart"
                        data-labels='@json($labels ?? [])'
                        data-omzet='@json($dataOmzet ?? [])'
                        data-transaksi='@json($dataTransaksi ?? [])'></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body p-4">
                <h5 class="card-title mb-1">Total Omzet</h5>
                <h2 class="mb-1">Rp {{ number_format($omzet,0,',','.') }}</h2>
                <div class="d-flex align-items-center text-success mb-4">
                    <i class="fas fa-arrow-up me-1"></i>
                    <span>15.3% dari bulan lalu</span>
                </div>
                
                <h5 class="card-title mt-4 mb-3">Aktivitas Terbaru</h5>
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-icon bg-primary">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-0">Transaksi Baru</h6>
                            <small class="text-muted">5 menit lalu</small>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon bg-success">
                            <i class="fas fa-check"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-0">Transaksi Selesai</h6>
                            <small class="text-muted">1 jam lalu</small>
                        </div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-icon bg-info">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <div class="timeline-content">
                            <h6 class="mb-0">Member Baru</h6>
                            <small class="text-muted">3 jam lalu</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="card">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="card-title mb-0">Transaksi Terbaru</h5>
            <a href="{{ route('transaksis.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Kode Invoice</th>
                        <th>Member</th>
                        <th>Tanggal</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentTransaksis ?? [] as $transaksi)
                        <tr>
                            <td><span class="fw-semibold">{{ $transaksi->kode_invoice }}</span></td>
                            <td>{{ $transaksi->member->nama }}</td>
                            <td>{{ \Carbon\Carbon::parse($transaksi->tgl)->format('d M Y') }}</td>
                            <td>Rp {{ number_format($transaksi->details->sum(function($detail) { return $detail->qty * $detail->paket->harga; }), 0, ',', '.') }}</td>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="fas fa-inbox fa-2x mb-3"></i>
                                <p>Belum ada transaksi terbaru.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const rootStyles = getComputedStyle(document.documentElement);
        const primaryColor = rootStyles.getPropertyValue('--primary-color').trim();
        const primaryDark = rootStyles.getPropertyValue('--primary-dark').trim();
        const textColor = rootStyles.getPropertyValue('--text-light').trim();
        const gridColor = rootStyles.getPropertyValue('--border-color').trim();

        function renderMainChart() {
            const canvas = document.getElementById('mainChart');
            if (!canvas) return;

            const ctx = canvas.getContext('2d');
            const labels = JSON.parse(canvas.dataset.labels || '[]');
            const omzetData = JSON.parse(canvas.dataset.omzet || '[]');
            const transaksiData = JSON.parse(canvas.dataset.transaksi || '[]');

            const omzetGradient = ctx.createLinearGradient(0, 0, 0, 320);
            omzetGradient.addColorStop(0, primaryColor + 'BF'); // 75% opacity
            omzetGradient.addColorStop(1, primaryColor + '00'); // 0% opacity

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Omzet',
                            data: omzetData,
                            type: 'line',
                            borderColor: primaryDark,
                            backgroundColor: omzetGradient,
                            fill: true,
                            tension: 0.4,
                            yAxisID: 'yOmzet',
                        },
                        {
                            label: 'Transaksi',
                            data: transaksiData,
                            type: 'bar',
                            backgroundColor: primaryColor + '40', // 25% opacity
                            borderColor: primaryColor + '40',
                            borderRadius: 6,
                            yAxisID: 'yTransaksi',
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'top', align: 'end' },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: '#fff',
                            titleColor: '#1F2937',
                            bodyColor: '#6B7280',
                            borderColor: gridColor,
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) label += ': ';
                                    if (context.dataset.yAxisID === 'yOmzet') {
                                        label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(context.parsed.y);
                                    } else {
                                        label += context.parsed.y;
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    scales: {
                        yOmzet: {
                            position: 'left',
                            beginAtZero: true,
                            grid: { color: gridColor },
                            ticks: {
                                color: textColor,
                                callback: (value) => new Intl.NumberFormat('id-ID', { notation: 'compact' }).format(value)
                            }
                        },
                        yTransaksi: {
                            position: 'right',
                            beginAtZero: true,
                            grid: { drawOnChartArea: false },
                            ticks: { color: textColor }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: textColor }
                        }
                    }
                }
            });
        }
        
        renderMainChart();
    });
</script>

<style>
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
    }
    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: var(--text-dark);
    }
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
    }
    .timeline-item:last-child {
        padding-bottom: 0;
    }
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -21px;
        top: 8px;
        width: 2px;
        height: 100%;
        background-color: var(--border-color);
    }
    .timeline-item:last-child::before {
        display: none;
    }
    .timeline-icon {
        position: absolute;
        left: -30px;
        top: 0;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        color: #fff;
    }
    .badge.status-baru { background-color: #FEF3C7; color: #92400E; }
    .badge.status-proses { background-color: #DBEAFE; color: #1E40AF; }
    .badge.status-selesai { background-color: #D1FAE5; color: #065F46; }
    .badge.status-diambil { background-color: #E0E7FF; color: #3730A3; }
    .badge.payment-paid { background-color: #D1FAE5; color: #065F46; }
    .badge.payment-unpaid { background-color: #FEF2F2; color: #991B1B; }
</style>
@endpush