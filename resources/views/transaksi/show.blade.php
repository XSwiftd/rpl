@extends('layouts.app')

@section('title', 'Detail Nota #' . $transaksi->id_transaksi)
@section('page-title', 'Detail Nota Transaksi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 d-print-none">
        <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Transaksi
        </a>
        <div class="d-flex gap-2">
            <button type="button" onclick="window.print()" class="btn btn-outline-dark btn-sm">
                <i class="bi bi-printer me-1"></i> Cetak Nota
            </button>
            <a href="{{ route('transaksi.create') }}" class="btn btn-primary btn-sm fw-semibold">
                <i class="bi bi-cart-plus me-1"></i> Transaksi Baru
            </a>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                    @php
                        $namaToko = $transaksi->toko->nama_toko ?? auth()->user()->nama_toko ?? 'WarungKu';
                    @endphp

                    {{-- Header Toko & Nomor Nota --}}
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-start gap-3 border-bottom pb-4 mb-4">
                        <div>
                            <h2 class="h4 fw-bold text-dark mb-1">{{ $namaToko }}</h2>
                            <div class="text-muted small">Sistem Kasir &amp; Stok WarungKu</div>
                        </div>
                        <div class="text-sm-end">
                            <span class="badge {{ $transaksi->metode_pembayaran === 'Utang' ? 'bg-warning text-dark' : 'bg-success' }} mb-2">
                                {{ $transaksi->metode_pembayaran }}
                            </span>
                            <div class="fw-bold text-primary fs-5">#{{ $transaksi->id_transaksi }}</div>
                            <small class="text-muted">{{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }} WIB</small>
                        </div>
                    </div>

                    {{-- Info Pelanggan & Status Pembayaran --}}
                    <div class="row g-3 mb-4 small">
                        <div class="col-6">
                            <div class="text-muted">Pelanggan</div>
                            <div class="fw-semibold text-dark">{{ $transaksi->pelanggan->nama_pelanggan ?? 'Pelanggan Umum' }}</div>
                            @if ($transaksi->pelanggan && $transaksi->pelanggan->nomor_telepon)
                                <div class="text-muted">{{ $transaksi->pelanggan->nomor_telepon }}</div>
                            @endif
                        </div>
                        <div class="col-6 text-end">
                            <div class="text-muted">Status Pembayaran</div>
                            <div class="fw-semibold text-dark">
                                @if ($transaksi->metode_pembayaran === 'Utang' && $transaksi->utang)
                                    {{ $transaksi->utang->status_utang }}
                                @elseif ($transaksi->metode_pembayaran === 'Utang')
                                    Belum Lunas
                                @else
                                    Tunai / Lunas
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Tabel Item Belanja --}}
                    <div class="table-responsive mb-4">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 6%;">No</th>
                                    <th>Nama Barang</th>
                                    <th class="text-end">Harga</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transaksi->detailTransaksi as $index => $detail)
                                    <tr>
                                        <td class="text-center text-muted small">{{ $index + 1 }}</td>
                                        <td class="fw-semibold text-dark">{{ $detail->produk->nama_produk ?? 'Produk #' . $detail->id_produk }}</td>
                                        <td class="text-end small">Rp {{ number_format($detail->harga_jual_saat_ini, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $detail->jumlah }} {{ $detail->produk->satuan ?? '' }}</td>
                                        <td class="text-end fw-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Ringkasan Total Pembayaran --}}
                    <div class="row justify-content-end">
                        <div class="col-12 col-sm-6">
                            <table class="table table-sm table-borderless mb-0">
                                <tr>
                                    <td class="text-muted">Total Belanja</td>
                                    <td class="text-end fw-bold fs-5 text-dark">
                                        Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @if ($transaksi->metode_pembayaran === 'Utang')
                                    <tr>
                                        <td class="text-muted">Status Pembayaran</td>
                                        <td class="text-end fw-semibold text-warning-emphasis">Dicatat ke Utang / Kasbon</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="fw-semibold text-danger">Nominal Utang</td>
                                        <td class="text-end fw-bold text-danger">
                                            Rp {{ number_format($transaksi->utang->jumlah_utang ?? $transaksi->total_bayar, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @else
                                    <tr>
                                        <td class="text-muted">Tunai Dibayar</td>
                                        <td class="text-end">Rp {{ number_format($transaksi->uang_dibayar, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="fw-semibold text-success">Kembalian</td>
                                        <td class="text-end fw-bold text-success">
                                            Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endif
                            </table>
                        </div>
                    </div>

                    <div class="text-center text-muted small border-top pt-4 mt-4">
                        Terima kasih telah berbelanja di <strong>{{ $namaToko }}</strong>.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
