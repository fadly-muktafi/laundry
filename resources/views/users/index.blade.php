<h2>Data User</h2>
<a href="{{ route('users.create') }}">Tambah User</a>
<table border="1">
    <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Role</th>
        <th>Outlet</th>
        <th>Aksi</th>
    </tr>
    @foreach($users as $user)
    <tr>
        <td>{{ $user->nama }}</td>
        <td>{{ $user->username }}</td>
        <td>{{ $user->role }}</td>
        <td>{{ $user->outlet->nama ?? '-' }}</td>
        <td>
            <a href="{{ route('users.edit',$user->id) }}">Edit</a>
            <form action="{{ route('users.destroy',$user->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin hapus?')">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
