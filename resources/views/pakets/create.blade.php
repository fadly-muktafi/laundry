<h2>Tambah Paket</h2>
<form action="{{ route('pakets.store') }}" method="POST">
    @csrf
    <label>Outlet</label><br>
    <select name="id_outlet" required>
        @foreach($outlets as $outlet)
            <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
        @endforeach
    </select><br>
    <label>Jenis</label><br>
    <select name="jenis" required>
        <option value="kiloan">Kiloan</option>
        <option value="selimut">Selimut</option>
        <option value="bed_cover">Bed Cover</option>
        <option value="kaos">Kaos</option>
        <option value="lain">Lain</option>
    </select><br>
    <label>Nama Paket</label><br>
    <input type="text" name="nama_paket" required><br>
    <label>Harga</label><br>
    <input type="number" name="harga" required><br>
    <button type="submit">Simpan</button>
</form>
