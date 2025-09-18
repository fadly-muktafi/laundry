<h2>Edit Member</h2>
<form action="{{ route('members.update',$member->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nama</label><br>
    <input type="text" name="nama" value="{{ $member->nama }}" required><br>
    <label>Alamat</label><br>
    <textarea name="alamat" required>{{ $member->alamat }}</textarea><br>
    <label>Jenis Kelamin</label><br>
    <select name="jenis_kelamin" required>
        <option value="L" {{ $member->jenis_kelamin=='L' ? 'selected':'' }}>Laki-laki</option>
        <option value="P" {{ $member->jenis_kelamin=='P' ? 'selected':'' }}>Perempuan</option>
    </select><br>
    <label>Telepon</label><br>
    <input type="text" name="tlp" value="{{ $member->tlp }}" required><br>
    <button type="submit">Update</button>
</form>
