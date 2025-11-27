@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white text-center fs-4">
            Daftar Pembeli
        </div>
        <div class="card-body">
            <a href="{{ route('pembeli.create') }}" class="btn btn-primary mb-3">Tambah Barang</a>
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle mb-0">
                    <thead class="table-info">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Jenis Kelamin</th>
                            <th>Alamat</th>
                            <th>Kode Pos</th>
                            <th>Kota</th>
                            <th>Tanggal Lahir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pembelis as $pembeli)
                        <tr>
                            <td>{{ $pembeli->id }}</td>
                            <td>{{ $pembeli->nama }}</td>
                            <td>{{ $pembeli->jenisKelamin }}</td>
                            <td>{{ $pembeli->alamat }}</td>
                            <td>{{ $pembeli->kode_pos }}</td>
                            <td>{{ $pembeli->kota }}</td>
                            <td>{{ $pembeli->tanggal_lahir }}</td>
                            <td>
                                <a href="{{ route('pembeli.show', $pembeli->id) }}" class="btn btn-info btn-sm">Detail</a>
                                <a href="{{ route('pembeli.edit', $pembeli->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('pembeli.destroy', $pembeli->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus pembeli ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Tidak ada data pembeli.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
