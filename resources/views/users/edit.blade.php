@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit User</h1>
        <p class="page-subtitle">Formulir untuk mengedit data pengguna.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('users.update',$user->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" id="nama" value="{{ $user->nama }}" required>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" id="username" value="{{ $user->username }}" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" id="password" placeholder="Kosongkan jika tidak diubah">
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="role" class="form-label">Role</label>
                            <select name="role" class="form-select" id="role" required>
                                <option value="admin" {{ $user->role=='admin'?'selected':'' }}>Admin</option>
                                <option value="kasir" {{ $user->role=='kasir'?'selected':'' }}>Kasir</option>
                                <option value="owner" {{ $user->role=='owner'?'selected':'' }}>Owner</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="id_outlet" class="form-label">Outlet</label>
                            <select name="id_outlet" class="form-select" id="id_outlet">
                                <option value="">- Tanpa Outlet -</option>
                                @foreach($outlets as $outlet)
                                    <option value="{{ $outlet->id }}" {{ $user->id_outlet==$outlet->id?'selected':'' }}>
                                        {{ $outlet->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection