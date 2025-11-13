@extends('layouts.master')
@section('content')

<div class="content-wrapper" style="background: linear-gradient(135deg, #a445b2, #d41872, #ff0066); min-height: 100vh;">

    <!-- Content Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Tambah Data Barang</h2>
        </div>
    </section>

    <!-- Main Content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color: #fff;">
                <div class="card-body">
                    <form action="{{ route('barang.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" name="gambar"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @error('gambar')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" name="nama_barang"
                                   value="{{ old('nama_barang') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @error('nama_barang')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                            <div class="mb-3">
                            <label class="form-label">kategori</label>
                            <input type="text" class="form-control" name="kategori"
                                   value="{{ old('kategori') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @error('kategori')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">harga</label>
                            <input type="text" class="form-control" name="harga"
                                   value="{{ old('harga') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @error('harga')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">stok</label>
                            <input type="text" class="form-control" name="stok"
                                   value="{{ old('stok') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @error('stok')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">diskon</label>
                            <input type="text" class="form-control" name="diskon"
                                   value="{{ old('diskon') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                            @error('diskon')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>



                        <button type="submit" class="btn btn-warning" style="border-radius: 10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('barang.index') }}" class="btn btn-danger" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
