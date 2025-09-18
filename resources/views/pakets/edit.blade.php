<h2>Edit Paket</h2>
<form action="{{ route('pakets.update',$paket->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Outlet</label><br>
    <select name="id_outlet" required>
        @foreach($outlets as $outlet)
            <option value="{{ $outlet->id }}" {{ $paket->id_outlet==$outlet->id ? 'selected':'' }}>
                {{ $outlet->nama }}
            </option>
        @endforeach
    </select><br>
    <label>Jenis</label><br>
    <select name="jenis" required>
        <option value="kiloan" {{ $paket->jenis=='kiloan'?'selected':'' }}>Kiloan</option>
        <option value="selimut" {{ $paket->jenis=='selimut'?'selected':'' }}>Selimut</option>
        <option value="bed_cover" {{ $paket->jenis=='bed_cover'?'selected':'' }}>Bed Cover</option>
        <option value="kaos" {{ $paket->jenis=='kaos'?'selected':'' }}>Kaos</option>
        <option value="lain" {{ $paket->jenis=='lain'?'selected':'' }}>Lain</option>
    </select><br>
    <label>Nama Paket</label><br>
    <input type="text" name="nama_paket" value="{{ $paket->nama_paket }}" required><br>
    <label>Harga</label><br>
    <input type="number" name="harga" value="{{ $paket->harga }}" required><br>
    <button type="submit">Update</button>
</form>
