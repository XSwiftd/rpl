@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Form Tambah Produk</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('produk.store') }}" method="POST">
                        @csrf

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="nama_produk" class="form-label fw-semibold">
                                    Nama Produk <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('nama_produk') is-invalid @enderror"
                                       id="nama_produk"
                                       name="nama_produk"
                                       value="{{ old('nama_produk') }}"
                                       placeholder="Contoh: Beras Ramos 5kg"
                                       required autofocus>
                                @error('nama_produk')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="id_kategori" class="form-label fw-semibold">
                                    Kategori <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('id_kategori') is-invalid @enderror"
                                        id="id_kategori"
                                        name="id_kategori"
                                        required>
                                    <option value="">-- Pilih Kategori --</option>
                                    @foreach ($kategoriList as $kat)
                                        <option value="{{ $kat->id_kategori }}"
                                            {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                            {{ $kat->nama_kategori }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('id_kategori')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="harga_beli" class="form-label fw-semibold">
                                    Harga Beli (Rp) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control @error('harga_beli') is-invalid @enderror"
                                       id="harga_beli"
                                       name="harga_beli"
                                       value="{{ old('harga_beli', 0) }}"
                                       required>
                                @error('harga_beli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="harga_jual" class="form-label fw-semibold">
                                    Harga Jual (Rp) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       step="0.01"
                                       min="0"
                                       class="form-control @error('harga_jual') is-invalid @enderror"
                                       id="harga_jual"
                                       name="harga_jual"
                                       value="{{ old('harga_jual', 0) }}"
                                       required>
                                @error('harga_jual')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="stok_saat_ini" class="form-label fw-semibold">
                                    Stok Saat Ini <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       min="0"
                                       class="form-control @error('stok_saat_ini') is-invalid @enderror"
                                       id="stok_saat_ini"
                                       name="stok_saat_ini"
                                       value="{{ old('stok_saat_ini', 0) }}"
                                       required>
                                @error('stok_saat_ini')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="stok_minimum" class="form-label fw-semibold">
                                    Stok Minimum <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       min="0"
                                       class="form-control @error('stok_minimum') is-invalid @enderror"
                                       id="stok_minimum"
                                       name="stok_minimum"
                                       value="{{ old('stok_minimum', 1) }}"
                                       required>
                                @error('stok_minimum')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-4">
                                <label for="satuan" class="form-label fw-semibold">
                                    Satuan <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       class="form-control @error('satuan') is-invalid @enderror"
                                       id="satuan"
                                       name="satuan"
                                       value="{{ old('satuan') }}"
                                       placeholder="pcs, kg, liter, pack"
                                       required>
                                @error('satuan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="lead_time" class="form-label fw-semibold">
                                    Lead Time Pengiriman (Hari) <span class="text-danger">*</span>
                                </label>
                                <input type="number"
                                       min="1"
                                       class="form-control @error('lead_time') is-invalid @enderror"
                                       id="lead_time"
                                       name="lead_time"
                                       value="{{ old('lead_time', 1) }}"
                                       required>
                                <small class="text-muted">Perkiraan lama waktu barang tiba setelah dipesan ke supplier.</small>
                                @error('lead_time')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-save me-1"></i>Simpan Produk
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection