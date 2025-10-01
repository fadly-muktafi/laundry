<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', sans-serif;
            font-size: 10px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 12px;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 7px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background-color: #f9f9f9;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .badge {
            display: inline-block;
            padding: 3px 7px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 9px;
            text-transform: uppercase;
            line-height: 1;
            border: 1px solid transparent;
        }
        .status-baru { background-color: #FEF9C3; color: #713F12; border-color: #FDE68A; }
        .status-proses { background-color: #DBEAFE; color: #1E40AF; border-color: #BFDBFE; }
        .status-selesai { background-color: #D1FAE5; color: #065F46; border-color: #A7F3D0; }
        .status-diambil { background-color: #E0E7FF; color: #3730A3; border-color: #C7D2FE; }
        .payment-paid { background-color: #D1FAE5; color: #065F46; border-color: #A7F3D0; }
        .payment-unpaid { background-color: #FEE2E2; color: #991B1B; border-color: #FECACA; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Transaksi</h1>
        <p>Periode: 
            @if(request('start_date') && request('end_date'))
                {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }} - {{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}
            @elseif(request('start_date'))
                Mulai dari {{ \Carbon\Carbon::parse(request('start_date'))->format('d M Y') }}
            @elseif(request('end_date'))
                Hingga {{ \Carbon\Carbon::parse(request('end_date'))->format('d M Y') }}
            @else
                Semua Transaksi
            @endif
        </p>
    </div>
    
    <table>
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
                <td>{{ \Carbon\Carbon::parse($t->tgl)->format('d/m/Y') }}</td>
                <td>{{ $t->kode_invoice }}</td>
                <td>{{ $t->member->nama }}</td>
                <td>
                    <span class="badge status-{{ $t->status }}">{{ ucfirst($t->status) }}</span>
                </td>
                <td>
                    <span class="badge payment-{{ $t->dibayar == 'dibayar' ? 'paid' : 'unpaid' }}">{{ ucfirst(str_replace('_', ' ', $t->dibayar)) }}</span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center">Tidak ada data transaksi untuk periode ini.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>