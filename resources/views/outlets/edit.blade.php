@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Outlet</h1>
        <p class="page-subtitle">Formulir untuk mengedit data outlet.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('outlets.update', $outlet->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="nama" class="form-label">Nama Outlet</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $outlet->nama) }}" required>
                        @error('nama')
                            <div class="text-danger mt-1 small">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="3" required>{{ old('alamat', $outlet->alamat) }}</textarea>
                        @error('alamat')
                            <div class="text-danger mt-1 small">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label for="tlp" class="form-label">Telepon</label>
                        <input type="text" class="form-control" id="tlp" name="tlp" value="{{ old('tlp', $outlet->tlp) }}" required>
                        @error('tlp')
                            <div class="text-danger mt-1 small">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-5">
                        <a href="{{ route('outlets.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update Outlet</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection