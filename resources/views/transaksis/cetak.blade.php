<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $transaksi->kode_invoice }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', sans-serif;
            font-size: 12px;
            color: #333;
            margin: 0;
        }
        .container {
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #000;
        }
        .header .invoice-code {
            font-size: 14px;
            color: #555;
        }
        .details {
            margin-bottom: 20px;
            display: table;
            width: 100%;
        }
        .details .left, .details .right {
            display: table-cell;
            vertical-align: top;
            width: 50%;
        }
        .details .right {
            text-align: right;
        }
        .details strong {
            display: block;
            color: #000;
            margin-bottom: 2px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border-bottom: 1px solid #eee;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f9f9f9;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
        }
        .text-end { text-align: right; }
        .total-section {
            margin-top: 20px;
            text-align: right;
        }
        .total-section strong {
            font-size: 16px;
            font-weight: 700;
            color: #000;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 11px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>INVOICE</h1>
            <div class="invoice-code">{{ $transaksi->kode_invoice }}</div>
        </div>

        <div class="details">
            <div class="left">
                <strong>Ditagihkan Kepada:</strong>
                {{ $transaksi->member->nama }}
                <br>
                {{ $transaksi->member->alamat }}
                <br>
                {{ $transaksi->member->tlp }}
            </div>
            <div class="right">
                <strong>Tanggal Transaksi:</strong> {{ \Carbon\Carbon::parse($transaksi->tgl)->format('d F Y') }}
                <br>
                <strong>Batas Waktu:</strong> {{ \Carbon\Carbon::parse($transaksi->batas_waktu)->format('d F Y') }}
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Paket</th>
                    <th class="text-end">Harga</th>
                    <th class="text-end">Qty</th>
                    <th class="text-end">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $d)
                <tr>
                    <td>{{ $d->paket->nama_paket }}</td>
                    <td class="text-end">Rp {{ number_format($d->paket->harga, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $d->qty }}</td>
                    <td class="text-end">Rp {{ number_format($d->qty * $d->paket->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            @php
                $total = $transaksi->details->sum(function($detail) {
                    return $detail->qty * $detail->paket->harga;
                });
            @endphp
            <strong>Total: Rp {{ number_format($total, 0, ',', '.') }}</strong>
        </div>

        <div class="footer">
            Terima kasih telah menggunakan layanan kami.
        </div>
    </div>
</body>
</html>