@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white fs-4 text-center">
            Detail Suplier
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td>{{ $suplier->nama }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $suplier->alamat }}</td>
                </tr>
                <tr>
                    <th>Kode Pos</th>
                    <td>{{ $suplier->kode_pos }}</td>
                </tr>
                <tr>
                    <th>Kota</th>
                    <td>{{ $suplier->kota }}</td>
                </tr>
            </table>
            <a href="{{ route('suplier.index') }}" class="btn btn-secondary w-100">Kembali</a>
        </div>
    </div>
</div>
@endsection
