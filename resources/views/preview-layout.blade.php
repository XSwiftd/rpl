@extends('layouts.app')

@section('title', 'Uji Tampilan WarungKu')
@section('page_title', 'Uji Struktur Layout & Komponen')

@section('content')
    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <strong>Berhasil!</strong> Komponen notifikasi, sidebar, navbar, dan format Rupiah siap digunakan.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Contoh Format Rupiah</div>
                    <div class="fs-4 fw-bold text-success mt-1">@rupiah(125000)</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Contoh Format Tanggal</div>
                    <div class="fs-4 fw-bold text-dark mt-1">@tanggal(now())</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small">Contoh Tanggal &amp; Waktu</div>
                    <div class="fs-5 fw-bold text-dark mt-1">@tanggalWaktu(now())</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">
            Contoh Tampilan Tabel Standar WarungKu
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Beras Ramos 5kg</td>
                            <td>@rupiah(68000)</td>
                            <td>12 Sak</td>
                            <td><span class="badge bg-success">Aman</span></td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td>Minyak Goreng 1L</td>
                            <td>@rupiah(16500)</td>
                            <td>2 Pouch</td>
                            <td><span class="badge bg-danger">Stok Menipis</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection