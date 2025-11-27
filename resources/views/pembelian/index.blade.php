@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white text-center fs-4">
            Daftar Pembelian
        </div>
        <div class="card-body">
            <a href="{{ route('pembelian.create') }}" class="btn btn-primary mb-3">Tambah Pembelian</a>
             @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <table class="table table-bordered table-striped">
                <thead class="table-info">
                    <tr>
                        <th>ID</th>
                        <th>Suplier</th>
                        <th>Barang</th>
                        <th>Jumlah</th>
                        <th>Total Harga</th>
                        <th>Tanggal Beli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($pembelians as $pembelian)
                    <tr>
                        <td>{{ $pembelian->id }}</td>
                        <td>{{ $pembelian->suplier->nama }}</td>
                        <td>{{ $pembelian->barang->name }}</td>
                        <td>{{ $pembelian->jumlah }}</td>
                        <td>Rp. {{ number_format($pembelian->barang->harga_jual * $pembelian->jumlah,0,',','.') }}</td>
                        <td>{{ $pembelian->tanggal_beli }}</td>
                        <td>
                            <a href="{{ route('pembelian.show', $pembelian->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('pembelian.edit', $pembelian->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('pembelian.destroy', $pembelian->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pembelian ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                    @if($pembelians->isEmpty())
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pembelian.</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
