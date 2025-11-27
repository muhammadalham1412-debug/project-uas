@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white text-center fs-4">
            Daftar Barang
        </div>
        <div class="card-body">
            <a href="{{ route('barang.create') }}" class="btn btn-primary mb-3">Tambah Barang</a>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-info">
                        <tr>
                            <th>ID</th>
                            <th>Nama Barang</th>
                            <th>varian</th>
                            <th>Harga Jual</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($barang as $barangItem)
                        <tr>
                            <td>{{ $barangItem->id }}</td>
                            <td>{{ $barangItem->name }}</td>
                            <td>{{ $barangItem->varian }}</td>
                            <td>Rp. {{ number_format($barangItem->harga_jual, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('barang.show', $barangItem->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('barang.edit', $barangItem->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('barang.destroy', $barangItem->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus barang ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada data barang.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection
