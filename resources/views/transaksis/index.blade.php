<h2>Data Transaksi</h2>
<a href="{{ route('transaksis.create') }}">Tambah Transaksi</a>
<table border="1">
    <tr>
        <th>Kode Invoice</th>
        <th>Member</th>
        <th>Status</th>
        <th>Pembayaran</th>
        <th>Aksi</th>
    </tr>
    @foreach($transaksis as $t)
    <tr>
        <td>{{ $t->kode_invoice }}</td>
        <td>{{ $t->member->nama }}</td>
        <td>{{ $t->status }}</td>
        <td>{{ $t->dibayar }}</td>
        <td>
            <a href="{{ route('transaksis.show',$t->id) }}">Detail</a> |
            <a href="{{ route('transaksis.edit',$t->id) }}">Edit</a>
            <form action="{{ route('transaksis.destroy',$t->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
