<h2>Edit Transaksi</h2>
<form action="{{ route('transaksis.update',$transaksi->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Status</label><br>
    <select name="status" required>
        <option value="baru" {{ $transaksi->status=='baru'?'selected':'' }}>Baru</option>
        <option value="proses" {{ $transaksi->status=='proses'?'selected':'' }}>Proses</option>
        <option value="selesai" {{ $transaksi->status=='selesai'?'selected':'' }}>Selesai</option>
        <option value="diambil" {{ $transaksi->status=='diambil'?'selected':'' }}>Diambil</option>
    </select><br>
    <label>Pembayaran</label><br>
    <select name="dibayar" required>
        <option value="belum_dibayar" {{ $transaksi->dibayar=='belum_dibayar'?'selected':'' }}>Belum Dibayar</option>
        <option value="dibayar" {{ $transaksi->dibayar=='dibayar'?'selected':'' }}>Dibayar</option>
    </select><br>
    <button type="submit">Update</button>
</form>
