@extends('layouts.app')

@section('title', 'Detail Transaksi #' . $transaksi->id_transaksi)
@section('page_title', 'Ringkasan & Detail Transaksi #' . $transaksi->id_transaksi)

@section('content')
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Informasi Transaksi #{{ $transaksi->id_transaksi }}</h6>
                <small class="text-muted">Dicatat pada @tanggalWaktu($transaksi->tanggal_transaksi)</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('transaksi.create') }}" class="btn btn-success btn-sm">
                    <i class="bi bi-cart-plus me-1"></i>Transaksi Baru
                </a>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary btn-sm">
                    <i class="bi bi-arrow-left me-1"></i>Riwayat Transaksi
                </a>
            </div>
        </div>

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="text-muted small">Metode Pembayaran</div>
                    <div class="fw-semibold fs-6 mt-1">
                        @if ($transaksi->metode_pembayaran === 'Tunai')
                            <span class="badge bg-success">Tunai</span>
                        @else
                            <span class="badge bg-warning text-dark">Utang</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Pelanggan</div>
                    <div class="fw-semibold fs-6 mt-1">
                        {{ $transaksi->pelanggan->nama_pelanggan ?? 'Umum / Tunai' }}
                    </div>
                    @if ($transaksi->pelanggan && $transaksi->pelanggan->nomor_telepon)
                        <div class="text-muted small">Telp: {{ $transaksi->pelanggan->nomor_telepon }}</div>
                    @endif
                </div>

                <div class="col-md-4">
                    <div class="text-muted small">Status Utang</div>
                    <div class="mt-1">
                        @if ($transaksi->metode_pembayaran === 'Utang' && $transaksi->utang)
                            @if ($transaksi->utang->status_utang === 'Lunas')
                                <span class="badge bg-primary">Lunas</span>
                            @else
                                <span class="badge bg-danger">Belum Lunas</span>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Rincian Barang Dibeli</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 55px;">No</th>
                                    <th>Nama Produk</th>
                                    <th class="text-center">Jumlah</th>
                                    <th class="text-end">Harga Saat Transaksi</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->detailTransaksi as $i => $detail)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td class="fw-semibold">{{ $detail->produk->nama_produk ?? 'Produk #' . $detail->id_produk }}</td>
                                        <td class="text-center">{{ $detail->jumlah }} {{ $detail->produk->satuan ?? '' }}</td>
                                        <td class="text-end">@rupiah($detail->harga_jual_saat_ini)</td>
                                        <td class="text-end fw-semibold">@rupiah($detail->subtotal)</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="fw-bold mb-0">Ringkasan Pembayaran</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Tagihan</span>
                        <span class="fw-bold fs-5 text-success">@rupiah($transaksi->total_bayar)</span>
                    </div>

                    @if ($transaksi->metode_pembayaran === 'Tunai')
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Uang Dibayarkan</span>
                            <span class="fw-semibold">@rupiah($transaksi->uang_dibayar)</span>
                        </div>
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span class="text-muted">Kembalian</span>
                            <span class="fw-bold text-primary">@rupiah($transaksi->kembalian)</span>
                        </div>
                    @else
                        <div class="d-flex justify-content-between border-top pt-2">
                            <span class="text-muted">Nominal Utang</span>
                            <span class="fw-bold text-danger">@rupiah($transaksi->utang->jumlah_utang ?? $transaksi->total_bayar)</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection