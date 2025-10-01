@extends('layouts.app')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Tambah Transaksi Baru</h1>
        <p class="page-subtitle">Formulir untuk menambahkan transaksi baru.</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-body p-4">
                <form action="{{ route('transaksis.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="id_member" class="form-label">Member</label>
                        <select class="form-select" id="id_member" name="id_member" required>
                            <option value="" selected disabled>Pilih Member</option>
                            @foreach($members as $member)
                                <option value="{{ $member->id }}">{{ $member->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <hr class="my-4">

                    <h5 class="mb-3">Detail Paket</h5>
                    <div id="paket-section">
                        <!-- Repeater Item -->
                        <div class="paket-item row g-3 align-items-center mb-3">
                            <div class="col-md-5">
                                <label class="form-label">Paket</label>
                                <select class="form-select paket-select" name="paket_id[]" required>
                                    <option value="" selected disabled>Pilih Paket</option>
                                    @foreach($pakets as $paket)
                                        <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}">{{ $paket->nama_paket }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Qty</label>
                                <input type="number" class="form-control qty-input" name="qty[]" min="1" value="1" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Subtotal</label>
                                <input type="text" class="form-control harga-display bg-light" value="Rp 0" readonly>
                            </div>
                            <div class="col-md-1">
                                <label class="form-label d-block">&nbsp;</label>
                                <button type="button" class="btn btn-outline-danger remove-paket" style="display:none;"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    </div>

                    <button type="button" class="btn btn-sm btn-outline-primary" id="add-paket">
                        <i class="fas fa-plus me-1"></i> Tambah Paket
                    </button>

                    <hr class="my-5">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('transaksis.index') }}" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const paketSection = document.getElementById('paket-section');
    const addPaketBtn = document.getElementById('add-paket');
    const paketTemplate = document.querySelector('.paket-item').cloneNode(true);

    function attachEventListeners(item) {
        const paketSelect = item.querySelector('.paket-select');
        const qtyInput = item.querySelector('.qty-input');
        const hargaDisplay = item.querySelector('.harga-display');
        const removeBtn = item.querySelector('.remove-paket');

        function updateHarga() {
            const selectedOption = paketSelect.options[paketSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const harga = parseInt(selectedOption.getAttribute('data-harga')) || 0;
                const qty = parseInt(qtyInput.value) || 0;
                const total = harga * qty;
                hargaDisplay.value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(total);
            } else {
                hargaDisplay.value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(0);
            }
        }

        paketSelect.addEventListener('change', updateHarga);
        qtyInput.addEventListener('input', updateHarga);
        
        removeBtn.style.display = 'block';
        removeBtn.addEventListener('click', function() {
            if (paketSection.querySelectorAll('.paket-item').length > 1) {
                item.remove();
            }
        });

        updateHarga();
    }

    addPaketBtn.addEventListener('click', function() {
        const newItem = paketTemplate.cloneNode(true);
        newItem.querySelector('.paket-select').value = '';
        newItem.querySelector('.qty-input').value = 1;
        paketSection.appendChild(newItem);
        attachEventListeners(newItem);
    });

    // Initial event listeners for the first item
    const firstItem = document.querySelector('.paket-item');
    attachEventListeners(firstItem);
    if (paketSection.querySelectorAll('.paket-item').length === 1) {
        firstItem.querySelector('.remove-paket').style.display = 'none';
    }
});
</script>
@endpush