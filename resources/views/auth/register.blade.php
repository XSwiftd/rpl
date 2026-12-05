@extends('layouts.guest')

@section('title', 'Daftar Toko Baru')

@section('content')
    <h5 class="fw-bold text-center mb-1">Daftarkan Toko Anda</h5>
    <p class="text-muted text-center small mb-4">Buat akun pemilik warung untuk mulai mengelola stok dan penjualan.</p>

    <form action="{{ route('register.proses') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nama_pemilik" class="form-label fw-semibold">Nama Pemilik <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control @error('nama_pemilik') is-invalid @enderror"
                   id="nama_pemilik"
                   name="nama_pemilik"
                   value="{{ old('nama_pemilik') }}"
                   placeholder="Contoh: Budi Santoso"
                   required autofocus>
            @error('nama_pemilik')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama_toko" class="form-label fw-semibold">Nama Toko / Warung <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control @error('nama_toko') is-invalid @enderror"
                   id="nama_toko"
                   name="nama_toko"
                   value="{{ old('nama_toko') }}"
                   placeholder="Contoh: Warung Sembako Berkah"
                   required>
            @error('nama_toko')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username <span class="text-danger">*</span></label>
            <input type="text"
                   class="form-control @error('username') is-invalid @enderror"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   placeholder="Minimal 4 karakter (huruf/angka)"
                   required>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
            <input type="password"
                   class="form-control @error('password') is-invalid @enderror"
                   id="password"
                   name="password"
                   placeholder="Minimal 6 karakter"
                   required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold">Konfirmasi Password <span class="text-danger">*</span></label>
            <input type="password"
                   class="form-control"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Ulangi password di atas"
                   required>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
            <i class="bi bi-person-plus me-1"></i>Daftar &amp; Masuk
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center small mb-0">
        Sudah memiliki akun toko?
        <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">Masuk di sini</a>
    </p>
@endsection