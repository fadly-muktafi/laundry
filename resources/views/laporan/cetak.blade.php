<!DOCTYPE html>
<html>
<head>
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Laporan Transaksi</h2>
    <table>
        <tr>
            <th>Tanggal</th>
            <th>Kode Invoice</th>
            <th>Member</th>
            <th>Status</th>
            <th>Pembayaran</th>
        </tr>
        @foreach($transaksis as $t)
        <tr>
            <td>{{ $t->tgl }}</td>
            <td>{{ $t->kode_invoice }}</td>
            <td>{{ $t->member->nama }}</td>
            <td>{{ $t->status }}</td>
            <td>{{ $t->dibayar }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
