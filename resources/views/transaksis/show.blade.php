<h2>Detail Transaksi</h2>
<p>Kode Invoice: {{ $transaksi->kode_invoice }}</p>
<p>Member: {{ $transaksi->member->nama }}</p>
<p>Status: {{ $transaksi->status }}</p>
<p>Pembayaran: {{ $transaksi->dibayar }}</p>

<h3>Detail Paket</h3>
<ul>
    @foreach($transaksi->details as $d)
        <li>{{ $d->paket->nama_paket }} x {{ $d->qty }} ({{ $d->keterangan }})</li>
    @endforeach
</ul>
