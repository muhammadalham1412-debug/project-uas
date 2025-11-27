@extends('layouts.sneat')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg rounded-4">
                <div class="card-header bg-info text-white text-center fs-4">
                    Detail Pesanan
                </div>
                <div class="card-body">

                    <table class="table table-borderless">
                        <tr>
                            <th>Pembeli</th>
                            <td>{{ $pesanan->pembeli->nama }}</td>
                        </tr>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <td>{{ $pesanan->pembeli->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>{{ $pesanan->pembeli->alamat }}, {{ $pesanan->pembeli->kota }} - {{ $pesanan->pembeli->kode_pos }}</td>
                        </tr>
                        <tr>
                            <th>Barang</th>
                            <td>{{ $pesanan->barang->name }}</td>
                        </tr>
                        <tr>
                            <th>Harga Satuan</th>
                            <td>{{ number_format($pesanan->barang->harga_jual,0,',','.') }}</td>
                        </tr>
                        <tr>
                            <th>Jumlah</th>
                            <td>{{ $pesanan->jumlah }}</td>
                        </tr>
                        <tr>
                            <th>Total Harga</th>
                            <td>{{ number_format($pesanan->total_harga,0,',','.') }}</td>
                        </tr>
                        <tr>
                            <th>Tanggal Pesan</th>
                            <td>{{ $pesanan->tanggal_pesan->format('d-m-Y') }}</td>
                        </tr>
                    </table>

                    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary w-100">Kembali</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
