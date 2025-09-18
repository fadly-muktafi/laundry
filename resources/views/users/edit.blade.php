<h2>Edit User</h2>
<form action="{{ route('users.update',$user->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $user->nama }}" required><br>
    <label>Username</label><br>
    <input type="text" name="username" value="{{ $user->username }}" required><br>
    <label>Password (kosongkan jika tidak diubah)</label><br>
    <input type="password" name="password"><br>
    <label>Role</label><br>
    <select name="role" required>
        <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
        <option value="kasir" {{ $user->role=='kasir'?'selected':'' }}>Kasir</option>
        <option value="owner" {{ $user->role=='owner'?'selected':'' }}>Owner</option>
    </select><br>
    <label>Outlet</label><br>
    <select name="id_outlet">
        <option value="">- Tanpa Outlet -</option>
        @foreach($outlets as $outlet)
            <option value="{{ $outlet->id }}" {{ $user->id_outlet==$outlet->id?'selected':'' }}>
                {{ $outlet->nama }}
            </option>
        @endforeach
    </select><br>
    <button type="submit">Update</button>
</form>
