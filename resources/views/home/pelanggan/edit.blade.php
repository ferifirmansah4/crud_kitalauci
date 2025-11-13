@extends('layouts.master')
@section('content')
<div class="content-wrapper" style="background: linear-gradient(135deg, #a445b2, #d41872, #ff0066); min-height: 100vh;">

    <!-- Content Header (Page header) -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Edit Data pelanggan</h2>
        </div>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="card" style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color: #fff;">
                <div class="card-body">
                    <form action="{{ route('pelanggan.update', $pelanggan->id) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama pelanggan</label>
                            <input type="text" class="form-control" name="nama_pelanggan"
                                   value="{{ $pelanggan->nama_pelanggan }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <input type="text" class="form-control" name="alamat"
                                   value="{{ $pelanggan->alamat }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">No. hp</label>
                            <input type="number" class="form-control" name="no_hp"
                                   value="{{ $pelanggan->no_hp }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius: 10px;">
                        </div>

                        <button type="submit" class="btn btn-warning" style="border-radius: 10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a class="btn btn-danger" href="{{ route('pelanggan.index') }}" style="border-radius: 10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
