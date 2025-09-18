<h2>Laporan Transaksi</h2>

<form method="GET" action="{{ route('laporan.index') }}">
    <label>Dari Tanggal</label>
    <input type="date" name="start_date" value="{{ request('start_date') }}">
    <label>Sampai</label>
    <input type="date" name="end_date" value="{{ request('end_date') }}">
    <button type="submit">Filter</button>
    <a href="{{ route('laporan.index') }}">Reset</a>
</form>

<a href="{{ route('laporan.cetak',['start_date'=>request('start_date'),'end_date'=>request('end_date')]) }}">
    Cetak PDF
</a>

<table border="1" cellpadding="5" cellspacing="0">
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
