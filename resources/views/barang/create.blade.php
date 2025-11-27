@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-4">
                <div class="card-header bg-success text-white text-center fs-4">
                    Tambah Barang
                </div>

                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('barang.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Varian</label>
                            <input type="text" name="varian" class="form-control" value="{{ old('varian') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Beli</label>
                            <input type="number" name="harga_beli" id="harga_beli" class="form-control" value="{{ old('harga_beli') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="number" name="harga_jual" id="harga_jual" class="form-control" value="{{ old('harga_jual') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Total</label>
                            <input type="number" id="harga_total" class="form-control" readonly>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Simpan</button>
                         <div>
                         <a href="{{ route('barang.index') }}" class="btn btn-secondary mb-3 w-100">Kembali</a>
                         </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const hargaBeli = document.getElementById('harga_beli');
    const hargaJual = document.getElementById('harga_jual');
    const hargaTotal = document.getElementById('harga_total');

    function hitungTotal() {
        const beli = parseFloat(hargaBeli.value) || 0;
        const jual = parseFloat(hargaJual.value) || 0;
        hargaTotal.value = beli + jual;
    }

    hargaBeli.addEventListener('input', hitungTotal);
    hargaJual.addEventListener('input', hitungTotal);

    hitungTotal();
</script>
@endsection

