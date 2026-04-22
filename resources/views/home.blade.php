@extends('adminlte::page')

@section('title', 'Dashboard | NayyLaundry')

@section('content_header')
    <h1>Dashboard Utama</h1>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Selamat Datang, {{ auth()->user()->name }}!</h3>
                </div>
                <div class="card-body">
                    <p>Anda login sebagai: <strong>{{ strtoupper(auth()->user()->role) }}</strong></p>
                    <hr>
                    
                    @if(auth()->user()->role == 'admin')
                        <h5>Menu Cepat Admin:</h5>
                        <a href="{{ route('transaksi.index') }}" class="btn btn-info">
                            <i class="fas fa-list"></i> Lihat Semua Transaksi
                        </a>
                        <a href="{{ route('transaksi.laporan') }}" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Cetak Laporan
                        </a>
                    @else
                        <h5>Menu Pelanggan:</h5>
                        <p>Silakan klik tombol di bawah untuk membuat pesanan laundry baru.</p>
                        <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus-circle"></i> Buat Pesanan Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection