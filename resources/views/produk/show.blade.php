@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
    @php
        $isLowStock = $produk->isStokMenipis();
        $margin = $produk->harga_jual - $produk->harga_beli;
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
        </a>
        <div class="d-flex gap-2">
            <a href="{{ route('produk.edit', $produk->id_produk) }}" class="btn btn-warning btn-sm fw-semibold">
                <i class="bi bi-pencil me-1"></i> Ubah Produk
            </a>
            <form action="{{ route('produk.destroy', $produk->id_produk) }}" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus produk {{ addslashes($produk->nama_produk) }}?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">
                                {{ $produk->kategori->nama_kategori ?? 'Tanpa Kategori' }}
                            </span>
                            <h2 class="h4 fw-bold text-dark mb-0">{{ $produk->nama_produk }}</h2>
                        </div>
                        @if ($produk->stok_saat_ini <= 0)
                            <span class="badge bg-danger fs-6">Stok Habis</span>
                        @elseif ($isLowStock)
                            <span class="badge bg-warning text-dark fs-6">Stok Menipis</span>
                        @else
                            <span class="badge bg-success fs-6">Stok Aman</span>
                        @endif
                    </div>

                    <hr>

                    <div class="row g-3 mt-1">
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Satuan Barang</small>
                            <span class="fw-semibold text-dark">{{ $produk->satuan }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Harga Beli</small>
                            <span class="fw-semibold text-dark">Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Harga Jual</small>
                            <span class="fw-bold text-primary">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Estimasi Laba / Satuan</small>
                            <span class="fw-semibold {{ $margin >= 0 ? 'text-success' : 'text-danger' }}">
                                Rp {{ number_format($margin, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Lead Time Pemasok</small>
                            <span class="fw-semibold text-dark">{{ $produk->lead_time }} hari</span>
                        </div>
                        <div class="col-6 col-md-4">
                            <small class="text-muted d-block">Terakhir Diperbarui</small>
                            <span class="fw-semibold text-dark">{{ $produk->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="h6 fw-bold text-dark mb-3">Ringkasan Persediaan</h3>
                        <div class="p-3 bg-light rounded-3 border mb-3 text-center">
                            <small class="text-muted d-block mb-1">Stok Saat Ini</small>
                            <div class="display-6 fw-bold {{ $isLowStock ? 'text-danger' : 'text-dark' }}">
                                {{ $produk->stok_saat_ini }}
                            </div>
                            <span class="text-muted small">{{ $produk->satuan }}</span>
                        </div>

                        <div class="d-flex justify-content-between py-2 border-bottom small">
                            <span class="text-muted">Batas Stok Minimum</span>
                            <span class="fw-semibold text-dark">{{ $produk->stok_minimum }} {{ $produk->satuan }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2 small">
                            <span class="text-muted">Tanggal Ditambahkan</span>
                            <span class="fw-semibold text-dark">{{ $produk->created_at->format('d/m/Y') }}</span>
                        </div>
                    </div>

                    <div class="alert alert-light border small text-muted mb-0 mt-3">
                        <i class="bi bi-info-circle me-1"></i>
                        Perubahan jumlah stok melalui form edit produk akan tercatat pada riwayat mutasi stok di bawah.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-header bg-white border-bottom py-3 px-4">
            <h3 class="h6 fw-bold text-dark mb-0">
                <i class="bi bi-arrow-left-right text-primary me-1"></i> Riwayat Mutasi Stok Produk
            </h3>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Tanggal</th>
                            <th>Jenis Mutasi</th>
                            <th class="text-center">Jumlah</th>
                            <th class="pe-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produk->mutasiStok as $mutasi)
                            <tr>
                                <td class="ps-4 small text-muted">@tanggalWaktu($mutasi->tanggal_mutasi)</td>
                                <td>
                                    @if ($mutasi->jenis_mutasi === 'Masuk')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Masuk</span>
                                    @elseif ($mutasi->jenis_mutasi === 'Keluar')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Keluar</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">{{ $mutasi->jenis_mutasi }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold">{{ $mutasi->jumlah_perubahan }} {{ $produk->satuan }}</td>
                                <td class="pe-4 small">{{ $mutasi->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-clock-history fs-1 d-block mb-2 text-secondary"></i>
                                    <div class="fw-semibold">Belum ada mutasi stok</div>
                                    <small>Catatan mutasi akan muncul setelah ada transaksi atau perubahan stok.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
