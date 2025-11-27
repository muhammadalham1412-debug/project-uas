@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white text-center fs-4">
            Detail Pembelian
        </div>
        <div class="card-body">
            <div class="mb-3"><strong>ID:</strong> {{ $pembelian->id }}</div>
            <div class="mb-3"><strong>Suplier:</strong> {{ $pembelian->suplier->nama }}</div>
            <div class="mb-3"><strong>Barang:</strong> {{ $pembelian->barang->name }}</div>
            <div class="mb-3"><strong>Jumlah:</strong> {{ $pembelian->jumlah }}</div>
            <div class="mb-3"><strong>Harga Barang:</strong> {{ number_format($pembelian->barang->harga_jual,0,',','.') }}</div>
            <div class="mb-3"><strong>Total Harga:</strong> {{ number_format($pembelian->barang->harga_jual * $pembelian->jumlah,0,',','.') }}</div>
            <div class="mb-3"><strong>Tanggal Beli:</strong> {{ $pembelian->tanggal_beli }}</div>

            <a href="{{ route('pembelian.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
        </div>
    </div>
</div>
@endsection
