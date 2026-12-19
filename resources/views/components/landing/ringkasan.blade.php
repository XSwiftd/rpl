@php
    $metrics = [
        [
            'label' => 'Transaksi hari ini',
            'value' => '12 transaksi',
            'note' => 'Sudah tercatat hari ini',
            'icon' => 'bi-receipt',
            'tone' => 'bg-primary-subtle text-primary',
        ],
        [
            'label' => 'Total produk',
            'value' => '48 produk',
            'note' => 'Tersimpan di katalog',
            'icon' => 'bi-box-seam',
            'tone' => 'bg-success-subtle text-success',
        ],
        [
            'label' => 'Stok menipis',
            'value' => '3 barang',
            'note' => 'Sudah di batas minimum',
            'icon' => 'bi-exclamation-triangle',
            'tone' => 'bg-warning-subtle text-warning-emphasis',
        ],
        [
            'label' => 'Kategori produk',
            'value' => '6 kategori',
            'note' => 'Mengelompokkan barang',
            'icon' => 'bi-tags',
            'tone' => 'bg-info-subtle text-info',
        ],
    ];

    $transactions = [
        ['invoice' => '#1048', 'date' => '12 Des', 'method' => 'Tunai', 'total' => 'Rp 84.500'],
        ['invoice' => '#1047', 'date' => '12 Des', 'method' => 'Utang', 'total' => 'Rp 46.000'],
        ['invoice' => '#1046', 'date' => '12 Des', 'method' => 'Tunai', 'total' => 'Rp 12.000'],
    ];
@endphp

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-header bg-white border-bottom py-3 px-3 px-sm-4 d-flex align-items-center justify-content-between gap-2">
        <div>
            <div class="fw-bold text-dark">Ringkasan Toko</div>
            <small class="text-muted">Sabtu, 12 Desember 2026</small>
        </div>
        <span class="badge bg-light text-body-secondary border">Contoh tampilan</span>
    </div>

    <div class="card-body bg-light p-3 p-sm-4">
        <div class="row g-2">
            @foreach ($metrics as $metric)
                <div class="col-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100">
                        <div class="card-body p-3">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="text-muted fw-semibold lh-sm" style="font-size: 0.72rem;">{{ $metric['label'] }}</span>
                                <span class="stat-icon rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0 {{ $metric['tone'] }}">
                                    <i class="bi {{ $metric['icon'] }}" aria-hidden="true"></i>
                                </span>
                            </div>
                            <div class="fw-bold text-dark tnum" style="font-size: 0.98rem;">{{ $metric['value'] }}</div>
                            <small class="text-muted d-block lh-sm" style="font-size: 0.7rem;">{{ $metric['note'] }}</small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="card border-0 shadow-sm rounded-4 mt-2">
            <div class="card-header bg-white border-bottom py-2 px-3 d-flex align-items-center justify-content-between gap-2">
                <span class="small fw-bold text-dark">
                    <i class="bi bi-clock-history text-primary me-1" aria-hidden="true"></i> Transaksi terakhir
                </span>
                <span class="small fw-semibold text-primary">Lihat semua</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-preview align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">No. Transaksi</th>
                            <th>Metode</th>
                            <th class="text-end pe-3">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $row)
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-semibold text-dark tnum d-block" style="font-size: 0.75rem;">{{ $row['invoice'] }}</span>
                                    <small class="text-muted">{{ $row['date'] }}</small>
                                </td>
                                <td>
                                    @if ($row['method'] === 'Tunai')
                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Tunai</span>
                                    @else
                                        <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">Utang</span>
                                    @endif
                                </td>
                                <td class="text-end pe-3 fw-semibold text-dark tnum">{{ $row['total'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <p class="text-muted mb-0 mt-2" style="font-size: 0.72rem;">
            Angka di atas hanya contoh, bukan data toko kamu.
        </p>
    </div>
</div>
