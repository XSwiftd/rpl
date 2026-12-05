@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page_title', 'Riwayat Transaksi Penjualan')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
            <div>
                <h6 class="fw-bold mb-0">Daftar Riwayat Transaksi</h6>
                <small class="text-muted">Seluruh transaksi penjualan tunai maupun utang milik toko Anda</small>
            </div>
            <a href="{{ route('transaksi.create') }}" class="btn btn-success btn-sm">
                <i class="bi bi-cart-plus me-1"></i>Transaksi Baru
            </a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th style="width: 85px;">ID</th>
                            <th>Tanggal Transaksi</th>
                            <th>Pelanggan</th>
                            <th class="text-center">Jumlah Item</th>
                            <th>Metode</th>
                            <th>Status Utang</th>
                            <th class="text-end">Total Bayar</th>
                            <th class="text-center" style="width: 110px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksiList as $trx)
                            <tr>
                                <td class="fw-semibold">#{{ $trx->id_transaksi }}</td>
                                <td>@tanggalWaktu($trx->tanggal_transaksi)</td>
                                <td>{{ $trx->pelanggan->nama_pelanggan ?? 'Umum / Tunai' }}</td>
                                <td class="text-center">{{ $trx->detail_transaksi_count }} item</td>
                                <td>
                                    @if ($trx->metode_pembayaran === 'Tunai')
                                        <span class="badge bg-success">Tunai</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Utang</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($trx->metode_pembayaran === 'Utang' && $trx->utang)
                                        @if ($trx->utang->status_utang === 'Lunas')
                                            <span class="badge bg-primary">Lunas</span>
                                        @else
                                            <span class="badge bg-danger">Belum Lunas</span>
                                        @endif
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold">@rupiah($trx->total_bayar)</td>
                                <td class="text-center">
                                    <a href="{{ route('transaksi.show', $trx->id_transaksi) }}"
                                       class="btn btn-info btn-sm text-white">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted py-4">
                                    Belum ada transaksi penjualan tercatat. Klik <strong>Transaksi Baru</strong> untuk melakukan penjualan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $transaksiList->links() }}
            </div>
        </div>
    </div>
@endsection