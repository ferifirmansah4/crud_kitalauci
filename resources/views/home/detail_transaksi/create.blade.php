@extends('layouts.master')
@section('content')

<div class="content-wrapper" style="background: linear-gradient(135deg, #8e2de2, #4a00e0); min-height: 100vh;">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Tambah Data pelanggan</h2>
        </div>
    </section>

    <!-- Main -->
    <section class="content">
        <div class="container-fluid">
            <div class="card"
                 style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color:#fff;">
                <div class="card-body">
                    <form action="{{ route('pelanggan.store') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <!-- Nama pelanggan -->
                        <div class="mb-3">
                            <label for="nama_pelanggan" class="form-label">Nama pelanggan</label>
                            <input type="text" class="form-control" name="nama_pelanggan" id="nama_pelanggan"
                                   value="{{ old('nama_pelanggan') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('nama_pelanggan')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- No hp -->
                        <div class="mb-3">
                            <label for="no_hp" class="form-label">No. hp</label>
                            <input type="number" class="form-control" name="no_hp" id="no_hp"
                                   value="{{ old('no_hp') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('no_hp')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Alamat -->
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <input type="text" class="form-control" name="alamat" id="alamat"
                                   value="{{ old('alamat') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('alamat')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>


                        <!-- Tombol -->
                        <button type="submit" class="btn btn-warning" style="border-radius:10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-danger" style="border-radius:10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
