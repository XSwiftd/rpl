@extends('layouts.guest')

@section('title', 'Daftar Toko Baru')

@section('content')
    <h2 class="h5 fw-bold text-dark mb-1">Daftarkan Warung Anda</h2>
    <p class="text-muted small mb-4">Buat akun pemilik dan mulai kelola stok warung secara digital.</p>

    <form method="POST" action="{{ route('register.proses') }}" novalidate>
        @csrf

        <div class="mb-3">
            <label for="nama_pemilik" class="form-label fw-semibold small">
                Nama Pemilik <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                class="form-control @error('nama_pemilik') is-invalid @enderror"
                id="nama_pemilik"
                name="nama_pemilik"
                value="{{ old('nama_pemilik') }}"
                placeholder="Contoh: Ali Akbar"
                required
                autofocus
            >
            @error('nama_pemilik')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="nama_toko" class="form-label fw-semibold small">
                Nama Toko / Warung <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                class="form-control @error('nama_toko') is-invalid @enderror"
                id="nama_toko"
                name="nama_toko"
                value="{{ old('nama_toko') }}"
                placeholder="Contoh: Toko Ali Akbar"
                required
            >
            @error('nama_toko')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold small">
                Username <span class="text-danger">*</span>
            </label>
            <input
                type="text"
                class="form-control @error('username') is-invalid @enderror"
                id="username"
                name="username"
                value="{{ old('username') }}"
                placeholder="5–30 karakter (huruf kecil & angka)"
                autocapitalize="none"
                autocorrect="off"
                spellcheck="false"
                required
            >
            <div class="form-text small">Gunakan 5–30 karakter berupa huruf kecil (a–z) dan angka (0–9) tanpa spasi atau simbol.</div>
            @error('username')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label fw-semibold small">
                Password <span class="text-danger">*</span>
            </label>
            <input
                type="password"
                class="form-control @error('password') is-invalid @enderror"
                id="password"
                name="password"
                placeholder="Minimal 8 karakter (huruf & angka)"
                required
            >
            <div class="form-text small">Minimal 8 karakter dengan kombinasi huruf dan angka.</div>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="form-label fw-semibold small">
                Konfirmasi Password <span class="text-danger">*</span>
            </label>
            <input
                type="password"
                class="form-control"
                id="password_confirmation"
                name="password_confirmation"
                placeholder="Ulangi password di atas"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
            <i class="bi bi-shop-window me-1"></i> Daftar Sekarang
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center text-muted small mb-0">
        Sudah punya akun toko?
        <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Masuk di sini</a>
    </p>
@endsection