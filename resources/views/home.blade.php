@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg,#c7efff,#0fa9d3);
        min-height: 100vh;
        font-family: 'Nunito', sans-serif;
    }

    .page-title {
        font-size: 36px;
        font-weight: 800;
        color: #003a52;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 2px;
        text-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    /* Welcome Card */
    .welcome-card {
        background: #ffffffd9;
        border-radius: 18px;
        padding: 30px;
        color: #004b6a;
        border-left: 8px solid #0fa9d3;
        backdrop-filter: blur(10px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        transition: .3s ease;
    }
    .welcome-card:hover {
        transform: scale(1.02);
        box-shadow: 0 15px 35px rgba(0,0,0,0.18);
    }

    /* Dashboard Cards */
    .dashboard-card {
        background: rgba(255,255,255,.75);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 25px;
        text-align: center;
        border: 1px solid #ffffff50;
        color: #003c5b;
        font-weight: 600;
        transition: 0.3s ease;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    .dashboard-card:hover {
        transform: translateY(-7px) scale(1.03);
        background: #ffffffd9;
        box-shadow: 0 10px 30px rgba(0,0,0,0.22);
    }

    .dashboard-icon {
        font-size: 48px;
        margin-bottom: 15px;
    }

    /* Button Style */
    .dashboard-card a {
        font-weight: 700;
        border-radius: 50px;
        padding: 6px 18px;
        transition: .25s;
    }
    .dashboard-card a:hover {
        background: #0fa9d3 !important;
        border-color: #0fa9d3 !important;
        color: white !important;
        box-shadow: 0 0 10px rgba(0,210,255,0.8);
    }

    @media(max-width:768px){
        .dashboard-card{margin-bottom:20px}
    }
</style>


<div class="container mt-5">
    
    <h2 class="page-title text-center">📊 Dashboard Toko</h2>

    @if (session('status'))
        <div class="alert alert-success text-center">{{ session('status') }}</div>
    @endif

    <!-- Welcome -->
    <div class="welcome-card mb-4">
        <h4><b>Selamat Datang, {{ Auth::user()->name }}! 👋</b></h4>
        <p>Anda berhasil login. Silakan pilih menu di bawah untuk mengelola data.</p>
    </div>

    <!-- Menu Cards -->
    <div class="row g-4">
        
        <div class="col-md-4 col-sm-6">
            <div class="dashboard-card">
                <div class="dashboard-icon">📦</div>
                <h5>Barang</h5>
                <p>Kelola stok dan data barang.</p>
                <a href="{{ route('barang.index') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="dashboard-card">
                <div class="dashboard-icon">👨🏻‍💼</div>
                <h5>Pembeli</h5>
                <p>Kelola data pembeli / pasien.</p>
                <a href="{{ route('pembeli.index') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="dashboard-card">
                <div class="dashboard-icon">🛒</div>
                <h5>Pembelian</h5>
                <p>Kelola data pembelian dan transaksi.</p>
                <a href="{{ route('pembelian.index') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="dashboard-card">
                <div class="dashboard-icon">🧾</div>
                <h5>Pesanan</h5>
                <p>Kelola pemesanan barang.</p>
                <a href="{{ route('pesanan.index') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
            </div>
        </div>

        <div class="col-md-4 col-sm-6">
            <div class="dashboard-card">
                <div class="dashboard-icon">👤</div>
                <h5>Suplier</h5>
                <p>Kelola daftar data suplier.</p>
                <a href="{{ route('suplier.index') }}" class="btn btn-outline-primary btn-sm">Masuk</a>
            </div>
        </div>

    </div>

</div>
@endsection
