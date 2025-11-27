@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg rounded-4">
        <div class="card-header bg-info text-white fs-4 text-center">
            Daftar Suplier
        </div>
        <div class="card-body">
            <a href="{{ route('suplier.create') }}" class="btn btn-primary mb-3">Tambah Suplier</a>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Kode Pos</th>
                        <th>Kota</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($supliers as $suplier)
                    <tr>
                        <td>{{ $suplier->id }}</td>
                        <td>{{ $suplier->nama }}</td>
                        <td>{{ $suplier->alamat }}</td>
                        <td>{{ $suplier->kode_pos }}</td>
                        <td>{{ $suplier->kota }}</td>
                        <td>
                            <a href="{{ route('suplier.show', $suplier->id) }}" class="btn btn-info btn-sm">Detail</a>
                            <a href="{{ route('suplier.edit', $suplier->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('suplier.destroy', $suplier->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus suplier ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection