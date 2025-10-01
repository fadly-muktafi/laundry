@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Paket Baru</h1>
        <p class="page-subtitle">Formulir untuk menambahkan paket laundry baru.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('pakets.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="id_outlet" class="form-label">Outlet</label>
                        <select name="id_outlet" class="form-select" id="id_outlet" required>
                            @foreach($outlets as $outlet)
                                <option value="{{ $outlet->id }}">{{ $outlet->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-4">
                        <label for="nama_paket" class="form-label">Nama Paket</label>
                        <input type="text" name="nama_paket" class="form-control" id="nama_paket" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="jenis" class="form-label">Jenis Paket</label>
                            <select name="jenis" class="form-select" id="jenis" required>
                                <option value="kiloan">Kiloan</option>
                                <option value="selimut">Selimut</option>
                                <option value="bed_cover">Bed Cover</option>
                                <option value="kaos">Kaos</option>
                                <option value="lain">Lain-lain</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="harga" class="form-label">Harga</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="harga" class="form-control" id="harga" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('pakets.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Paket</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection