@extends('layouts.master')
@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #a445b2, #d41872, #ff0066); min-height: 100vh;">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Edit Data transaksi</h2>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color: #fff;">
                <div class="card-body">
                    <form action="{{ route('transaksi.update', $transaksi->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama kasir</label>
                            <input type="text" class="form-control" name="id_kasir"
                                   value="{{ $transaksi->id_kasir }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama pelanggan</label>
                            <input type="text" class="form-control" name="id_pelanggan"
                                   value="{{ $transaksi->id_pelanggan }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">tanggal_transaksi</label>
                            <input type="date" class="form-control" name="tanggal_transaksi"
                                   value="{{ $transaksi->tanggal_transaksi }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">total_harga</label>
                            <input type="number" class="form-control" name="total_harga"
                                   value="{{ $transaksi->total_harga }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>
                           <div class="mb-3">
                            <label class="form-label">metode_pembayaran</label>
                            <input type="text" class="form-control" name="metode_pembayaran"
                                   value="{{ $transaksi->metode_pembayaran }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-warning" style="border-radius: 10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a class="btn btn-danger" href="{{ route('transaksi.index') }}" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
