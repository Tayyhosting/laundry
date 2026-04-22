@extends('adminlte::page')

@section('title', 'Input Transaksi')

@section('content')
<div class="container-fluid pt-3">
    <div class="card card-primary">
        <div class="card-header"><h3 class="card-title">Tambah Transaksi</h3></div>
        <form action="{{ route('transaksi.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Nama Pelanggan</label>
                            <input type="text" name="nama_customer" class="form-control" 
                                value="{{ auth()->user()->role == 'customer' ? auth()->user()->name : '' }}" 
                                {{ auth()->user()->role == 'customer' ? 'readonly' : 'required' }}>
                        </div>
                        <div class="form-group">
                            <label>Nomor HP</label>
                            <input type="text" name="nomor_customer" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Alamat</label>
                            <textarea name="alamat_customer" class="form-control" rows="3" required></textarea>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Layanan</label>
                            <input type="text" id="layanan" name="layanan_cucian" class="form-control" placeholder="Contoh: Cuci Kiloan" required>
                        </div>
                        <div class="row">
                            <div class="col-6">
                                <label>Harga /Unit</label>
                                <input type="number" id="harga_satuan" class="form-control" placeholder="Rp">
                            </div>
                            <div class="col-6">
                                <label>Kuantitas (Qty)</label>
                                <input type="number" step="0.1" id="qty" name="kuantitas" class="form-control" required>
                            </div>
                        </div>
                        <div class="form-group mt-3">
                            <label>Total Harga</label>
                            <input type="number" id="total" name="harga" class="form-control" readonly>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer text-right">
                <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('js')
<script>
    $('#harga_satuan, #qty').on('input', function() {
        let h = $('#harga_satuan').val() || 0;
        let q = $('#qty').val() || 0;
        $('#total').val(h * q);
    });
</script>
@endsection