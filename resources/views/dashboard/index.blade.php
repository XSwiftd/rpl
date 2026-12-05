@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Toko')

@section('content')
    <!-- Kartu Identitas Toko Aktif (Verifikasi Isolasi Multi-Tenant) -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-success-subtle text-success border border-success-subtle mb-2">
                    <i class="bi bi-shield-check me-1"></i>Ruang Kerja Terisolasi &bull; ID Toko #{{ $toko->id_toko }}
                </span>
                <h4 class="fw-bold mb-1">{{ $toko->nama_toko }}</h4>
                <p class="text-muted mb-0">
                    Pemilik: <strong>{{ $toko->nama_pemilik }}</strong> &bull; Username: <code>{{ $toko->username }}</code>
                </p>
            </div>
            <div class="text-md-end text-muted small">
                <div>Tanggal Hari Ini</div>
                <div class="fw-semibold text-dark fs-6">@tanggal(now())</div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik Toko -->
    <div class="row g-3">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Kategori</div>
                            <div class="fs-3 fw-bold text-dark mt-1">{{ $totalKategori }}</div>
                        </div>
                        <div class="bg-primary-subtle text-primary rounded-3 p-3">
                            <i class="bi bi-tags fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Total Produk</div>
                            <div class="fs-3 fw-bold text-dark mt-1">{{ $totalProduk }}</div>
                        </div>
                        <div class="bg-success-subtle text-success rounded-3 p-3">
                            <i class="bi bi-box-seam fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Stok Menipis</div>
                            <div class="fs-3 fw-bold {{ $jumlahStokMenipis > 0 ? 'text-danger' : 'text-dark' }} mt-1">
                                {{ $jumlahStokMenipis }}
                            </div>
                        </div>
                        <div class="bg-danger-subtle text-danger rounded-3 p-3">
                            <i class="bi bi-exclamation-triangle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-muted small">Transaksi Hari Ini</div>
                            <div class="fs-3 fw-bold text-dark mt-1">{{ $transaksiHariIni }}</div>
                        </div>
                        <div class="bg-warning-subtle text-warning rounded-3 p-3">
                            <i class="bi bi-receipt fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection