@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Edit Transaksi</h1>
        <p class="page-subtitle">Formulir untuk mengedit data transaksi.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Invoice: <span class="text-primary">{{ $transaksi->kode_invoice }}</span></h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('transaksis.update',$transaksi->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label">Member</label>
                        <select name="id_member" class="form-select" required>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}" {{ $transaksi->id_member==$member->id?'selected':'' }}>
                                    {{ $member->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Paket</label>
                        <select name="id_paket" class="form-select" required>
                            @foreach($pakets as $paket)
                                <option value="{{ $paket->id }}" {{ $transaksi->details->first()->id_paket==$paket->id?'selected':'' }}>
                                    {{ $paket->nama_paket }} (Rp {{ number_format($paket->harga,0,',','.') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Jumlah (Qty)</label>
                        <input type="number" name="qty" class="form-control" value="{{ $transaksi->details->first()->qty }}" min="1" required>
                    </div>

                    <hr class="my-4">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">Status</label>
                            <select name="status" class="form-select">
                                <option value="baru" {{ $transaksi->status=='baru'?'selected':'' }}>Baru</option>
                                <option value="proses" {{ $transaksi->status=='proses'?'selected':'' }}>Proses</option>
                                <option value="selesai" {{ $transaksi->status=='selesai'?'selected':'' }}>Selesai</option>
                                <option value="diambil" {{ $transaksi->status=='diambil'?'selected':'' }}>Diambil</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">Pembayaran</label>
                            <select name="dibayar" class="form-select">
                                <option value="dibayar" {{ $transaksi->dibayar=='dibayar'?'selected':'' }}>Dibayar</option>
                                <option value="belum_dibayar" {{ $transaksi->dibayar=='belum_dibayar'?'selected':'' }}>Belum Dibayar</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection