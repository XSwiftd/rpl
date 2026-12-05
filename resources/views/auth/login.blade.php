@extends('layouts.guest')

@section('title', 'Masuk Aplikasi')

@section('content')
    <h5 class="fw-bold text-center mb-1">Masuk ke WarungKu</h5>
    <p class="text-muted text-center small mb-4">Masukkan username dan password akun toko Anda.</p>

    <form action="{{ route('login.proses') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="username" class="form-label fw-semibold">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-person"></i></span>
                <input type="text"
                       class="form-control @error('username') is-invalid @enderror"
                       id="username"
                       name="username"
                       value="{{ old('username') }}"
                       placeholder="Masukkan username"
                       required autofocus>
            </div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label fw-semibold">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                <input type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       id="password"
                       name="password"
                       placeholder="Masukkan password"
                       required>
            </div>
        </div>

        <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i>Masuk
        </button>
    </form>

    <hr class="my-4">

    <p class="text-center small mb-0">
        Belum mendaftarkan warung Anda?
        <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">Daftar Toko Baru</a>
    </p>
@endsection