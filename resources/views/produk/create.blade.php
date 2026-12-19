@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page-title', 'Tambah Produk Baru')

@section('content')
    <div class="mb-3">
        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
        </a>
    </div>

    @if ($kategoriList->isEmpty())
        <div class="alert alert-warning border-0 shadow-sm rounded-4 mb-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                <div>
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <strong>Belum ada kategori produk.</strong> Tambahkan minimal satu kategori terlebih dahulu sebelum membuat produk.
                </div>
                @if (Route::has('kategori.create'))
                    <a href="{{ route('kategori.create') }}" class="btn btn-sm btn-warning fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                    </a>
                @endif
            </div>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-bold text-dark mb-1">Formulir Produk Baru</h2>
            <p class="text-muted small mb-4">Lengkapi informasi produk di bawah ini sesuai barang yang dijual di warung.</p>

            <form method="POST" action="{{ route('produk.store') }}" novalidate>
                @csrf

                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nama_produk" class="form-label fw-semibold small">Nama Produk <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('nama_produk') is-invalid @enderror"
                            id="nama_produk"
                            name="nama_produk"
                            value="{{ old('nama_produk') }}"
                            placeholder="Contoh: Beras Ramos 5 kg"
                            required
                            autofocus
                        >
                        @error('nama_produk')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-6">
                        <label for="id_kategori" class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('id_kategori') is-invalid @enderror" id="id_kategori" name="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoriList as $category)
                                <option value="{{ $category->id_kategori }}" {{ (string) old('id_kategori') === (string) $category->id_kategori ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_kategori')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="satuan" class="form-label fw-semibold small">Satuan Barang <span class="text-danger">*</span></label>
                        <input
                            type="text"
                            class="form-control @error('satuan') is-invalid @enderror"
                            id="satuan"
                            name="satuan"
                            value="{{ old('satuan') }}"
                            placeholder="Contoh: pcs, kg, bungkus, dus"
                            required
                        >
                        @error('satuan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="harga_beli" class="form-label fw-semibold small">Harga Beli (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                class="form-control @error('harga_beli') is-invalid @enderror"
                                id="harga_beli"
                                name="harga_beli"
                                value="{{ old('harga_beli', 0) }}"
                                min="0"
                                step="any"
                                placeholder="0"
                                required
                            >
                            @error('harga_beli')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="harga_jual" class="form-label fw-semibold small">Harga Jual (Rp) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input
                                type="number"
                                class="form-control @error('harga_jual') is-invalid @enderror"
                                id="harga_jual"
                                name="harga_jual"
                                value="{{ old('harga_jual', 0) }}"
                                min="0"
                                step="any"
                                placeholder="0"
                                required
                            >
                            @error('harga_jual')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="stok_saat_ini" class="form-label fw-semibold small">Stok Saat Ini <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control @error('stok_saat_ini') is-invalid @enderror"
                            id="stok_saat_ini"
                            name="stok_saat_ini"
                            value="{{ old('stok_saat_ini', 0) }}"
                            min="0"
                            step="1"
                            required
                        >
                        @error('stok_saat_ini')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="stok_minimum" class="form-label fw-semibold small">Stok Minimum <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control @error('stok_minimum') is-invalid @enderror"
                            id="stok_minimum"
                            name="stok_minimum"
                            value="{{ old('stok_minimum', 1) }}"
                            min="0"
                            step="1"
                            required
                        >
                        <div class="form-text">Peringatan muncul jika stok mencapai batas ini.</div>
                        @error('stok_minimum')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 col-md-4">
                        <label for="lead_time" class="form-label fw-semibold small">Lead Time Pemasok (Hari) <span class="text-danger">*</span></label>
                        <input
                            type="number"
                            class="form-control @error('lead_time') is-invalid @enderror"
                            id="lead_time"
                            name="lead_time"
                            value="{{ old('lead_time', 1) }}"
                            min="1"
                            step="1"
                            required
                        >
                        <div class="form-text">Perkiraan lama waktu barang tiba setelah dipesan.</div>
                        @error('lead_time')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('produk.index') }}" class="btn btn-light border">Batal</a>
                    <button type="submit" class="btn btn-primary fw-semibold" {{ $kategoriList->isEmpty() ? 'disabled' : '' }}>
                        <i class="bi bi-save me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
