@extends('layouts.master')
@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #a445b2, #d41872, #ff0066); min-height: 100vh;">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Edit Data detail_transaksi</h2>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color: #fff;">
                <div class="card-body">
                    <form action="{{ route('detail_transaksi.update', $detail_transaksi->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama detail_transaksi</label>
                            <input type="text" class="form-control" name="id_transaksi"
                                   value="{{ $detail_transaksi->id_transaksi }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">id barang</label>
                            <input type="text" class="form-control" name="id_barang"
                                   value="{{ $detail_transaksi->id_barang }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                         <div class="mb-3">
                            <label class="form-label">jumlah</label>
                            <input type="text" class="form-control" name="jumlah"
                                   value="{{ $detail_transaksi->jumlah }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                         <div class="mb-3">
                            <label class="form-label">harga_satuan</label>
                            <input type="text" class="form-control" name="harga_satuan"
                                   value="{{ $detail_transaksi->harga_satuan }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. hp</label>
                            <input type="number" class="form-control" name="subtotal"
                                   value="{{ $detail_transaksi->subtotal }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-warning" style="border-radius: 10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a class="btn btn-danger" href="{{ route('detail_transaksi.index') }}" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
