<h2>Data Outlet</h2>
<a href="{{ route('outlets.create') }}">Tambah Outlet</a>
<table border="1">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>
    @foreach($outlets as $outlet)
    <tr>
        <td>{{ $outlet->nama }}</td>
        <td>{{ $outlet->alamat }}</td>
        <td>{{ $outlet->tlp }}</td>
        <td>
            <a href="{{ route('outlets.edit', $outlet->id) }}">Edit</a>
            <form action="{{ route('outlets.destroy',$outlet->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
