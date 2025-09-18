<h2>Tambah User</h2>
<form action="{{ route('users.store') }}" method="POST">
    @csrf
    <label>Nama</label><br>
    <input type="text" name="nama" required><br>
    <label>Username</label><br>
    <input type="text" name="username" required><br>
    <label>Password</label><br>
    <input type="password" name="password" required><br>
    <label>Role</label><br>
    <select name="role" required>
        <option value="admin">Admin</option>
        <option value="kasir">Kasir</option>
        <option value="owner">Owner</option>
    </select><br>
    <label>Outlet</label><br>
    <select name="id_outlet">
        <option value="">- Tanpa Outlet -</option>
        @foreach($outlets as $outlet)
            <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
        @endforeach
    </select><br>
    <button type="submit">Simpan</button>
</form>
