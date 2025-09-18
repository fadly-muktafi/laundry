<h2>Tambah Member</h2>
<form action="{{ route('members.store') }}" method="POST">
    @csrf
    <label>Nama</label><br>
    <input type="text" name="nama" required><br>
    <label>Alamat</label><br>
    <textarea name="alamat" required></textarea><br>
    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin" required>
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
    </select><br>
    <label>Telepon</label><br>
    <input type="text" name="tlp" required><br>
    <button type="submit">Simpan</button>
</form>
