@extends('layouts.app')

@section('title', 'Ubah Kategori')
@section('page-title', 'Ubah Data Kategori')

@section('content')
    <div class="mb-3">
        <a href="{{ route('kategori.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Kategori
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <h2 class="h5 fw-bold text-dark mb-1">Ubah Informasi Kategori</h2>
                    <p class="text-muted small mb-4">Perbarui nama kategori yang dipilih.</p>

                    <form method="POST" action="{{ route('kategori.update', $kategori->id_kategori) }}" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="mb-4">
                            <label for="nama_kategori" class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                class="form-control @error('nama_kategori') is-invalid @enderror"
                                id="nama_kategori"
                                name="nama_kategori"
                                value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                                maxlength="100"
                                required
                                autofocus
                            >
                            @error('nama_kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('kategori.index') }}" class="btn btn-light border">Batal</a>
                            <button type="submit" class="btn btn-primary fw-semibold">
                                <i class="bi bi-save me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
