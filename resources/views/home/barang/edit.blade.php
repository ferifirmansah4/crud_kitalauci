@extends('layouts.master')
@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #a445b2, #d41872, #ff0066); min-height: 100vh;">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Edit Data Barang</h2>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color: #fff;">
                <div class="card-body">
                    <form action="{{ route('barang.update', $barang->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" name="gambar"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @if ($barang->gambar)
                                <div class="mt-2">
                                    <img src="{{ asset('assets/gambar/' . $barang->gambar) }}" alt="Gambar lama" width="100" class="rounded">
                                </div>
                            @endif
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" name="nama_barang"
                                   value="{{ $barang->nama_barang }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">ID Jenis</label>
                            <input type="number" class="form-control" name="id_jenis"
                                   value="{{ $barang->id_jenis }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Beli</label>
                            <input type="text" class="form-control" name="harga_beli"
                                   value="{{ $barang->harga_beli }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Harga Jual</label>
                            <input type="text" class="form-control" name="harga_jual"
                                   value="{{ $barang->harga_jual }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" class="form-control" name="stok"
                                   value="{{ $barang->stok }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">diskon</label>
                            <input type="number" class="form-control" name="diskon"
                                   value="{{ $barang->diskon }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">harga setelah diskon</label>
                            <input type="number" class="form-control" name="hargasetelahdiskon"
                                   value="{{ $barang->hargasetelahdiskon }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-warning" style="border-radius: 10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a class="btn btn-danger" href="{{ route('barang.index') }}" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
