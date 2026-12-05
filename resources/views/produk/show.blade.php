@extends('layouts.app')

@section('title', 'Detail Produk')
@section('page_title', 'Detail Produk')

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h6 class="fw-bold mb-0">Informasi Produk: {{ $produk->nama_produk }}</h6>
            <div class="d-flex gap-2">
                <a href="{{ route('produk.edit', $produk->id_produk) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square me-1"></i>Ubah
                </a>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Nama Produk</div>
                    <div class="fw-semibold fs-6">{{ $produk->nama_produk }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Kategori</div>
                    <div class="fw-semibold fs-6">{{ $produk->kategori->nama_kategori ?? '-' }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted small">Status Stok</div>
                    @if ($produk->isStokMenipis())
                        <span class="badge bg-danger">Stok Menipis</span>
                    @else
                        <span class="badge bg-success">Stok Aman</span>
                    @endif
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Harga Beli</div>
                    <div class="fw-semibold">@rupiah($produk->harga_beli)</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Harga Jual</div>
                    <div class="fw-semibold text-success">@rupiah($produk->harga_jual)</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Stok Saat Ini / Minimum</div>
                    <div class="fw-semibold">
                        {{ $produk->stok_saat_ini }} {{ $produk->satuan }} / {{ $produk->stok_minimum }} {{ $produk->satuan }}
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted small">Lead Time</div>
                    <div class="fw-semibold">{{ $produk->lead_time }} hari</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h6 class="fw-bold mb-0">Riwayat Mutasi Stok Produk</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis Mutasi</th>
                            <th class="text-center">Jumlah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produk->mutasiStok as $mutasi)
                            <tr>
                                <td>@tanggalWaktu($mutasi->tanggal_mutasi)</td>
                                <td>
                                    @if ($mutasi->jenis_mutasi === 'Masuk')
                                        <span class="badge bg-success">{{ $mutasi->jenis_mutasi }}</span>
                                    @elseif ($mutasi->jenis_mutasi === 'Keluar')
                                        <span class="badge bg-danger">{{ $mutasi->jenis_mutasi }}</span>
                                    @else
                                        <span class="badge bg-secondary">{{ $mutasi->jenis_mutasi }}</span>
                                    @endif
                                </td>
                                <td class="text-center fw-semibold">{{ $mutasi->jumlah_perubahan }} {{ $produk->satuan }}</td>
                                <td>{{ $mutasi->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Belum ada catatan mutasi stok untuk produk ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection