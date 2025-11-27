@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white text-center fs-4">
            Detail Pembeli
        </div>
        <div class="card-body">
            <ul class="list-group list-group-flush">
                <li class="list-group-item"><strong>Nama:</strong> {{ $pembeli->nama }}</li>
                <li class="list-group-item"><strong>Jenis Kelamin:</strong> {{ $pembeli->jenis_kelamin }}</li>
                <li class="list-group-item"><strong>Alamat:</strong> {{ $pembeli->alamat }}</li>
                <li class="list-group-item"><strong>Kode Pos:</strong> {{ $pembeli->kode_pos }}</li>
                <li class="list-group-item"><strong>Kota:</strong> {{ $pembeli->kota }}</li>
                <li class="list-group-item"><strong>Tanggal Lahir:</strong> {{ $pembeli->tanggal_lahir }}</li>
            </ul>
            <a href="{{ route('pembeli.index') }}" class="btn btn-secondary mb-3">Kembali</a>
        </div>
    </div>
</div>
@endsection
