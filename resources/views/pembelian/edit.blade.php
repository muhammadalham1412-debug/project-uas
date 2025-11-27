@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-warning text-white text-center fs-4">Edit Pembelian</div>
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('pembelian.update', $pembelian->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Suplier</label>
                    <select name="suplier_id" class="form-select" required>
                        @foreach($supliers as $suplier)
                            <option value="{{ $suplier->id }}" {{ $pembelian->suplier_id==$suplier->id?'selected':'' }}>
                                {{ $suplier->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Barang</label>
                    <select name="barang_id" id="barang_id" class="form-select" required>
                        @foreach($barangs as $barang)
                            <option value="{{ $barang->id }}" data-harga="{{ $barang->harga_jual }}"
                                {{ $pembelian->barang_id==$barang->id?'selected':'' }}>
                                {{ $barang->name }} ({{ number_format($barang->harga_jual,0,',','.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ $pembelian->jumlah }}" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Beli</label>
                    <input type="date" name="tanggal_beli" class="form-control" value="{{ $pembelian->tanggal_beli }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Total Harga</label>
                    <input type="text" id="total_harga" class="form-control" readonly>
                </div>

                <button type="submit" class="btn btn-success w-100">Update</button>
                <a href="{{ route('pembelian.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </form>
        </div>
    </div>
</div>

<script>
const barangSelect = document.getElementById('barang_id');
const jumlahInput = document.getElementById('jumlah');
const totalInput = document.getElementById('total_harga');

function hitungTotal() {
    const selectedOption = barangSelect.selectedOptions[0];
    const harga = selectedOption ? parseFloat(selectedOption.dataset.harga) : 0;
    const jumlah = parseFloat(jumlahInput.value) || 0;
    totalInput.value = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(harga * jumlah);
}

barangSelect.addEventListener('change', hitungTotal);
jumlahInput.addEventListener('input', hitungTotal);

hitungTotal();
</script>
@endsection

