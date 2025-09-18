<h2>Tambah Transaksi</h2>
<form action="{{ route('transaksis.store') }}" method="POST">
    @csrf
    <label>Member</label><br>
    <select name="id_member" required>
        @foreach($members as $m)
            <option value="{{ $m->id }}">{{ $m->nama }}</option>
        @endforeach
    </select><br><br>

    <h3>Paket Cucian</h3>
    <div id="paket-list">
        <div>
            <select name="paket_id[]" required>
                @foreach($pakets as $p)
                    <option value="{{ $p->id }}">{{ $p->nama_paket }} - {{ number_format($p->harga) }}</option>
                @endforeach
            </select>
            <input type="number" name="qty[]" value="1" min="1" required>
            <input type="text" name="keterangan[]" placeholder="Keterangan">
        </div>
    </div>

    <button type="submit">Simpan</button>
</form>
