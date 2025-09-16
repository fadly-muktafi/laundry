<h2>Data Member</h2>
<a href="{{ route('members.create') }}">Tambah Member</a>
<table border="1">
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Jenis Kelamin</th>
        <th>Telepon</th>
        <th>Aksi</th>
    </tr>
    @foreach($members as $member)
    <tr>
        <td>{{ $member->nama }}</td>
        <td>{{ $member->alamat }}</td>
        <td>{{ $member->jenis_kelamin }}</td>
        <td>{{ $member->tlp }}</td>
        <td>
            <a href="{{ route('members.edit', $member->id) }}">Edit</a>
            <form action="{{ route('members.destroy',$member->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
