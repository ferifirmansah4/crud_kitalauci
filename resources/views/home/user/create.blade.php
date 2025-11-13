@extends('layouts.master')
@section('content')

<div class="content-wrapper" style="background: linear-gradient(135deg, #8e2de2, #4a00e0); min-height: 100vh;">

    <!-- Header -->
    <section class="content-header">
        <div class="container-fluid">
            <h2 class="text-white">Tambah Data User</h2>
        </div>
    </section>

    <!-- Main -->
    <section class="content">
        <div class="container-fluid">
            <div class="card"
                 style="background: rgba(255,255,255,0.1); border-radius: 15px; backdrop-filter: blur(12px); color:#fff;">
                <div class="card-body">
                    <form action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
                        @csrf


                        <!-- Nama -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama User</label>
                            <input type="text" class="form-control" name="name" id="name"
                                   value="{{ old('name') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('name')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" id="email"
                                   value="{{ old('email') }}"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('email')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" name="password" id="password"
                                   style="background: rgba(255,255,255,0.2); color:white; border-radius:10px;">
                            @error('password')
                                <div class="alert alert-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tombol -->
                        <button type="submit" class="btn btn-warning" style="border-radius:10px;">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                        <a href="{{ route('user.index') }}" class="btn btn-danger" style="border-radius:10px;">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection
