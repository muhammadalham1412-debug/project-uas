@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-4">
                <div class="card-header bg-warning text-white text-center fs-4">
                    Edit Pembeli
                </div>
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

                    <form action="{{ route('pembeli.update', $pembeli->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="nama" class="form-control" value="{{ old('nama', $pembeli->nama) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label d-block">Jenis Kelamin</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenisKelamin" id="jkL" value="Laki-Laki" 
                                    {{ old('jenisKelamin', $pembeli->jenisKelamin)=='Laki-Laki' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="jkL">Laki-laki</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="jenisKelamin" id="jkP" value="Perempuan" 
                                    {{ old('jenisKelamin', $pembeli->jenisKelamin)=='Perempuan' ? 'checked' : '' }} required>
                                <label class="form-check-label" for="jkP">Perempuan</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $pembeli->alamat) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="kode_pos" class="form-control" value="{{ old('kode_pos', $pembeli->kode_pos) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kota</label>
                            <input type="text" name="kota" class="form-control" value="{{ old('kota', $pembeli->kota) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pembeli->tanggal_lahir) }}" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100 mb-2">Simpan</button>
                        <a href="{{ route('pembeli.index') }}" class="btn btn-secondary w-100">Kembali</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
