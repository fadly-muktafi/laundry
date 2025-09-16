<h2>Data Paket</h2>
<a href="{{ route('pakets.create') }}">Tambah Paket</a>
<table border="1">
    <tr>
        <th>Jenis</th>
        <th>Nama Paket</th>
        <th>Harga</th>
        <th>Aksi</th>
    </tr>
    @foreach($pakets as $paket)
    <tr>
        <td>{{ $paket->jenis }}</td>
        <td>{{ $paket->nama_paket }}</td>
        <td>{{ $paket->harga }}</td>
        <td>
            <a href="{{ route('pakets.edit', $paket->id) }}">Edit</a>
            <form action="{{ route('pakets.destroy',$paket->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
