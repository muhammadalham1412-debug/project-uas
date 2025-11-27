@extends('layouts.sneat')

@section('content')
<div>
    <div class="container mt-5">
        <div class="card shadow-lg rounded-4">
            <div class="card-header bg-info text-white text-center fs-4">
                Detail Barang
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th>No</th>
                        <td>{{ $barang->id }}</td>
                    </tr>
                    <tr>
                        <th>Nama Barang</th>
                        <td>{{ $barang->name }}</td>
                    </tr>
                    <tr>
                        <th>Varian</th>
                        <td>{{ $barang->varian }}</td>
                    </tr>
                    <tr>
                        <th>Harga Jual</th>
                        <td>{{ number_format($barang->harga_jual, 0, ',', '.') }}</td>
                    </tr>
                </table>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary w-100">Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection